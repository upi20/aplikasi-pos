<?php

namespace App\Services\Pos;

use App\Models\Pos\Product;
use App\Models\Pos\StockMovement;
use App\Models\Pos\StockOpname;
use App\Models\Pos\StockOpnameItem;
use Illuminate\Support\Facades\DB;

class StockOpnameService
{
    /**
     * Create a new stock opname document in DRAFT status.
     *
     * @param string      $countedAt  Date (Y-m-d)
     * @param string|null $notes
     * @param int|null    $userId     created_by_user_id
     * @return StockOpname
     */
    public static function createDraft(string $countedAt, ?string $notes, ?int $userId): StockOpname
    {
        return DB::transaction(function () use ($countedAt, $notes, $userId) {
            $opname = StockOpname::create([
                'status'             => StockOpname::STATUS_DRAFT,
                'counted_at'         => $countedAt,
                'created_by_user_id' => $userId,
                'notes'              => $notes,
            ]);

            // Generate opname_no from ID
            $opname->generateOpnameNo();

            return $opname->fresh();
        });
    }

    /**
     * Replace items for a DRAFT opname.
     *
     * @param StockOpname $opname
     * @param array       $items  Array of ['product_id' => int, 'physical_qty' => int]
     * @throws \RuntimeException
     */
    public static function updateItems(StockOpname $opname, array $items): void
    {
        if (!$opname->isDraft()) {
            throw new \RuntimeException('Hanya dokumen DRAFT yang bisa diubah item-nya.');
        }

        DB::transaction(function () use ($opname, $items) {
            // Remove existing items
            $opname->items()->delete();

            // Insert new items
            foreach ($items as $item) {
                StockOpnameItem::create([
                    'stock_opname_id'    => $opname->id,
                    'product_id'         => $item['product_id'],
                    'system_qty_snapshot' => 0, // Will be filled at submit time
                    'physical_qty'       => $item['physical_qty'],
                    'diff_qty'           => 0, // Will be calculated at submit time
                ]);
            }
        });
    }

    /**
     * Submit the opname: capture system_qty_snapshot, calculate diff_qty, lock document.
     *
     * AC-OPN-03: Saat submit, sistem menyimpan system_qty_snapshot untuk tiap item.
     * AC-OPN-04: Setelah SUBMITTED, item tidak dapat diubah.
     *
     * @param StockOpname $opname
     * @throws \RuntimeException
     */
    public static function submit(StockOpname $opname): void
    {
        if (!$opname->isDraft()) {
            throw new \RuntimeException('Hanya dokumen DRAFT yang bisa di-submit.');
        }

        $opname->load('items');

        if ($opname->items->isEmpty()) {
            throw new \RuntimeException('Tidak ada item untuk di-submit. Tambahkan produk terlebih dahulu.');
        }

        DB::transaction(function () use ($opname) {
            // Capture snapshot for each item
            foreach ($opname->items as $item) {
                $systemQty = StockService::getOnHand($item->product_id);
                $diffQty = $item->physical_qty - $systemQty;

                $item->update([
                    'system_qty_snapshot' => $systemQty,
                    'diff_qty'            => $diffQty,
                ]);
            }

            $opname->update([
                'status'       => StockOpname::STATUS_SUBMITTED,
                'submitted_at' => now(),
            ]);
        });
    }

    /**
     * Approve the opname: create stock movements for items with diff_qty != 0.
     *
     * AC-OPN-05: Hanya Admin (atau role yang ditentukan) dapat approve.
     * AC-OPN-06: Saat approve, sistem membuat stock movement untuk produk dengan selisih ≠ 0.
     * AC-OPN-07: Stock movement terkait opname menyimpan reference ke dokumen opname.
     *
     * @param StockOpname $opname
     * @param int         $userId  approved_by_user_id
     * @throws \RuntimeException
     */
    public static function approve(StockOpname $opname, int $userId): void
    {
        if (!$opname->isSubmitted()) {
            throw new \RuntimeException('Hanya dokumen SUBMITTED yang bisa di-approve.');
        }

        $opname->load('items');

        DB::transaction(function () use ($opname, $userId) {
            foreach ($opname->items as $item) {
                if ($item->diff_qty !== 0) {
                    StockService::recordMovement(
                        productId: $item->product_id,
                        refType: StockMovement::REF_STOCK_OPNAME,
                        refId: $opname->id,
                        movementType: StockMovement::TYPE_STOCK_OPNAME,
                        qtyChange: $item->diff_qty,
                        userId: $userId,
                        notes: "Stok opname {$opname->opname_no}: selisih {$item->diff_qty}",
                    );
                }
            }

            $opname->update([
                'status'              => StockOpname::STATUS_APPROVED,
                'approved_at'         => now(),
                'approved_by_user_id' => $userId,
            ]);
        });
    }

    /**
     * Cancel the opname. No stock effect.
     *
     * @param StockOpname $opname
     * @throws \RuntimeException
     */
    public static function cancel(StockOpname $opname): void
    {
        if ($opname->isApproved()) {
            throw new \RuntimeException('Dokumen yang sudah APPROVED tidak bisa dibatalkan.');
        }

        if ($opname->isCancelled()) {
            throw new \RuntimeException('Dokumen sudah dibatalkan.');
        }

        $opname->update([
            'status' => StockOpname::STATUS_CANCELLED,
        ]);
    }
}
