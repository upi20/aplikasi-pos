<?php

namespace App\Services\Pos;

use App\Models\Pos\StockAdjustment;
use App\Models\Pos\StockAdjustmentItem;
use App\Models\Pos\StockMovement;
use Illuminate\Support\Facades\DB;

class StockAdjustmentService
{
    /**
     * Create a new stock adjustment document in DRAFT status.
     *
     * @param string      $reason
     * @param string|null $notes
     * @param int|null    $userId
     * @return StockAdjustment
     */
    public static function createDraft(string $reason, ?string $notes, ?int $userId): StockAdjustment
    {
        return DB::transaction(function () use ($reason, $notes, $userId) {
            $adj = StockAdjustment::create([
                'status'             => StockAdjustment::STATUS_DRAFT,
                'reason'             => $reason,
                'created_by_user_id' => $userId,
                'notes'              => $notes,
            ]);

            $adj->generateAdjustmentNo();

            return $adj->fresh();
        });
    }

    /**
     * Replace items for a DRAFT adjustment.
     *
     * @param StockAdjustment $adj
     * @param array           $items  Array of ['product_id' => int, 'qty_change' => int, 'notes' => string|null]
     * @throws \RuntimeException
     */
    public static function updateItems(StockAdjustment $adj, array $items): void
    {
        if (!$adj->isDraft()) {
            throw new \RuntimeException('Hanya dokumen DRAFT yang bisa diubah item-nya.');
        }

        DB::transaction(function () use ($adj, $items) {
            $adj->items()->delete();

            foreach ($items as $item) {
                StockAdjustmentItem::create([
                    'stock_adjustment_id' => $adj->id,
                    'product_id'          => $item['product_id'],
                    'qty_change'          => $item['qty_change'],
                    'notes'               => $item['notes'] ?? null,
                ]);
            }
        });
    }

    /**
     * Submit the adjustment: create stock movements for each item.
     *
     * Setelah disubmit, sistem menambahkan StockMovement bertipe ADJUSTMENT per item.
     *
     * @param StockAdjustment $adj
     * @throws \RuntimeException
     */
    public static function submit(StockAdjustment $adj): void
    {
        if (!$adj->isDraft()) {
            throw new \RuntimeException('Hanya dokumen DRAFT yang bisa di-submit.');
        }

        $adj->load('items');

        if ($adj->items->isEmpty()) {
            throw new \RuntimeException('Tidak ada item untuk di-submit. Tambahkan produk terlebih dahulu.');
        }

        DB::transaction(function () use ($adj) {
            foreach ($adj->items as $item) {
                if ($item->qty_change === 0) {
                    continue; // Skip zero changes
                }

                StockService::recordMovement(
                    productId: $item->product_id,
                    refType: StockMovement::REF_ADJUSTMENT,
                    refId: $adj->id,
                    movementType: StockMovement::TYPE_ADJUSTMENT,
                    qtyChange: $item->qty_change,
                    userId: $adj->created_by_user_id,
                    notes: "Penyesuaian stok {$adj->adjustment_no}: {$adj->reason}",
                );
            }

            $adj->update([
                'status'       => StockAdjustment::STATUS_SUBMITTED,
                'submitted_at' => now(),
            ]);
        });
    }

    /**
     * Cancel the adjustment. Only DRAFT can be cancelled.
     *
     * @param StockAdjustment $adj
     * @throws \RuntimeException
     */
    public static function cancel(StockAdjustment $adj): void
    {
        if ($adj->isSubmitted()) {
            throw new \RuntimeException('Dokumen yang sudah SUBMITTED tidak bisa dibatalkan.');
        }

        if ($adj->isCancelled()) {
            throw new \RuntimeException('Dokumen sudah dibatalkan.');
        }

        $adj->update([
            'status' => StockAdjustment::STATUS_CANCELLED,
        ]);
    }
}
