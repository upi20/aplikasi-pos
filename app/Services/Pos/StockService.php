<?php

namespace App\Services\Pos;

use App\Models\Pos\Product;
use App\Models\Pos\StockMovement;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Record a stock movement and update the denormalized stock_on_hand.
     *
     * MUST be called inside a DB transaction by the caller.
     *
     * @param int         $productId
     * @param string      $refType        StockMovement::REF_*
     * @param int|null    $refId          ID dokumen referensi
     * @param string      $movementType   StockMovement::TYPE_*
     * @param int         $qtyChange      Positif = masuk, negatif = keluar
     * @param int|null    $userId         created_by_user_id
     * @param string|null $notes
     * @return StockMovement
     */
    public static function recordMovement(
        int $productId,
        string $refType,
        ?int $refId,
        string $movementType,
        int $qtyChange,
        ?int $userId = null,
        ?string $notes = null,
    ): StockMovement {
        // Create the movement record
        $movement = StockMovement::create([
            'product_id'         => $productId,
            'ref_type'           => $refType,
            'ref_id'             => $refId,
            'movement_type'      => $movementType,
            'qty_change'         => $qtyChange,
            'occurred_at'        => now(),
            'created_by_user_id' => $userId,
            'notes'              => $notes,
        ]);

        // Update denormalized stock_on_hand with row-level lock
        Product::where('id', $productId)
            ->lockForUpdate()
            ->increment('stock_on_hand', $qtyChange);

        return $movement;
    }

    /**
     * Get current stock on hand from denormalized field.
     */
    public static function getOnHand(int $productId): int
    {
        return (int) Product::where('id', $productId)->value('stock_on_hand');
    }

    /**
     * Get current stock on hand recalculated from ledger (for verification).
     */
    public static function getOnHandFromLedger(int $productId): int
    {
        return (int) StockMovement::where('product_id', $productId)->sum('qty_change');
    }
}
