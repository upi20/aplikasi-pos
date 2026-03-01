<?php

namespace App\Services\Pos;

use App\Models\Pos\Receiving;
use App\Models\Pos\ReceivingItem;
use App\Models\Pos\StockMovement;
use Illuminate\Support\Facades\DB;

class ReceivingService
{
    /**
     * Create a new receiving document in DRAFT status.
     */
    public static function createDraft(?int $supplierId, ?string $notes, ?int $userId): Receiving
    {
        return DB::transaction(function () use ($supplierId, $notes, $userId) {
            $rcv = Receiving::create([
                'status'             => Receiving::STATUS_DRAFT,
                'supplier_id'        => $supplierId,
                'created_by_user_id' => $userId,
                'notes'              => $notes,
            ]);

            $rcv->generateReceivingNo();

            return $rcv->fresh();
        });
    }

    /**
     * Replace items for a DRAFT receiving.
     */
    public static function updateItems(Receiving $rcv, array $items): void
    {
        if (!$rcv->isDraft()) {
            throw new \RuntimeException('Hanya dokumen DRAFT yang bisa diubah item-nya.');
        }

        DB::transaction(function () use ($rcv, $items) {
            $rcv->items()->delete();

            foreach ($items as $item) {
                ReceivingItem::create([
                    'receiving_id' => $rcv->id,
                    'product_id'   => $item['product_id'],
                    'qty'          => $item['qty'],
                    'cost_price'   => $item['cost_price'] ?? 0,
                    'notes'        => $item['notes'] ?? null,
                ]);
            }
        });
    }

    /**
     * Submit the receiving: create stock movements for each item (positive qty).
     * Also optionally update product cost_price.
     */
    public static function submit(Receiving $rcv): void
    {
        if (!$rcv->isDraft()) {
            throw new \RuntimeException('Hanya dokumen DRAFT yang bisa di-submit.');
        }

        $rcv->load('items');

        if ($rcv->items->isEmpty()) {
            throw new \RuntimeException('Tidak ada item untuk di-submit. Tambahkan produk terlebih dahulu.');
        }

        DB::transaction(function () use ($rcv) {
            foreach ($rcv->items as $item) {
                if ($item->qty <= 0) {
                    continue;
                }

                StockService::recordMovement(
                    productId: $item->product_id,
                    refType: StockMovement::REF_RECEIVING,
                    refId: $rcv->id,
                    movementType: StockMovement::TYPE_RECEIVING,
                    qtyChange: $item->qty, // always positive for receiving
                    userId: $rcv->created_by_user_id,
                    notes: "Penerimaan barang {$rcv->receiving_no}",
                );

                // Update product cost_price if provided
                if ($item->cost_price > 0) {
                    \App\Models\Pos\Product::where('id', $item->product_id)
                        ->update(['cost_price' => $item->cost_price]);
                }
            }

            $rcv->update([
                'status'      => Receiving::STATUS_SUBMITTED,
                'received_at' => now(),
            ]);
        });
    }

    /**
     * Cancel the receiving. Only DRAFT can be cancelled.
     */
    public static function cancel(Receiving $rcv): void
    {
        if ($rcv->isSubmitted()) {
            throw new \RuntimeException('Dokumen yang sudah SUBMITTED tidak bisa dibatalkan.');
        }

        if ($rcv->isCancelled()) {
            throw new \RuntimeException('Dokumen sudah dibatalkan.');
        }

        $rcv->update([
            'status' => Receiving::STATUS_CANCELLED,
        ]);
    }
}
