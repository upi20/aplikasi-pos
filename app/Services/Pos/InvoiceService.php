<?php

namespace App\Services\Pos;

use App\Models\Pos\Invoice;
use App\Models\Pos\InvoiceItem;
use App\Models\Pos\InvoiceSequence;
use App\Models\Pos\Product;
use App\Models\Pos\StockMovement;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    /**
     * Generate a unique invoice number using DB sequence with row locking.
     * Format: INV-YYYYMM-XXXXXX
     *
     * MUST be called inside a DB transaction.
     */
    public static function generateInvoiceNo(): string
    {
        $yearMonth = now()->format('Ym'); // e.g. 202603

        // Get or create the sequence row with row-level lock
        $seq = InvoiceSequence::lockForUpdate()->firstOrCreate(
            ['year_month' => $yearMonth],
            ['last_number' => 0]
        );

        $seq->increment('last_number');
        $seq->refresh();

        $number = str_pad($seq->last_number, 6, '0', STR_PAD_LEFT);

        return "INV-{$yearMonth}-{$number}";
    }

    /**
     * Create a full invoice with items, snapshot, and stock movements.
     *
     * @param array $data [
     *   'customer_id'    => ?int,
     *   'client_id'      => ?int,
     *   'payment_method' => string (CASH|TRANSFER|QR|CARD|TEMPO),
     *   'due_date'       => ?string (Y-m-d, required if TEMPO),
     *   'discount_amount' => float (invoice-level discount, default 0),
     *   'tax_amount'     => float (invoice-level tax, default 0),
     *   'notes'          => ?string,
     *   'items'          => [
     *     ['product_id' => int, 'qty' => float, 'discount_amount' => float],
     *     ...
     *   ],
     * ]
     * @param int $cashierUserId
     * @param bool $strictStock  Reject if qty > stock_on_hand
     * @return Invoice
     *
     * @throws \InvalidArgumentException
     * @throws \RuntimeException
     */
    public static function checkout(array $data, int $cashierUserId, bool $strictStock = false): Invoice
    {
        return DB::transaction(function () use ($data, $cashierUserId, $strictStock) {

            $items = $data['items'] ?? [];
            if (empty($items)) {
                throw new \InvalidArgumentException('Invoice harus memiliki minimal 1 item.');
            }

            // Collect product IDs and lock rows
            $productIds = array_column($items, 'product_id');
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Validate products exist & active
            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                if (!$product) {
                    throw new \InvalidArgumentException("Produk ID {$item['product_id']} tidak ditemukan.");
                }
                if (!$product->is_active) {
                    throw new \InvalidArgumentException("Produk \"{$product->name}\" tidak aktif.");
                }
                if ($item['qty'] <= 0) {
                    throw new \InvalidArgumentException("Qty untuk \"{$product->name}\" harus > 0.");
                }
                if ($strictStock && $product->stock_on_hand < $item['qty']) {
                    throw new \InvalidArgumentException(
                        "Stok \"{$product->name}\" tidak cukup. Tersedia: {$product->stock_on_hand}, diminta: {$item['qty']}."
                    );
                }
            }

            // Generate invoice number
            $invoiceNo = static::generateInvoiceNo();

            // Calculate totals
            $subtotal = 0;
            $invoiceItems = [];
            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                $unitPrice = $product->sell_price;
                $qty = $item['qty'];
                $itemDiscount = $item['discount_amount'] ?? 0;
                $lineTotal = ($unitPrice * $qty) - $itemDiscount;

                $subtotal += $lineTotal;

                $invoiceItems[] = [
                    'product_id'           => $product->id,
                    'product_sku_snapshot'  => $product->sku,
                    'product_name_snapshot' => $product->name,
                    'unit_price_snapshot'   => $unitPrice,
                    'qty'                   => $qty,
                    'discount_amount'       => $itemDiscount,
                    'line_total'            => $lineTotal,
                ];
            }

            $discountAmount = $data['discount_amount'] ?? 0;
            $taxAmount = $data['tax_amount'] ?? 0;
            $totalAmount = $subtotal - $discountAmount + $taxAmount;

            // Determine status
            $paymentMethod = $data['payment_method'] ?? Invoice::PAY_CASH;
            $status = ($paymentMethod === Invoice::PAY_TEMPO)
                ? Invoice::STATUS_UNPAID
                : Invoice::STATUS_PAID;

            // Create invoice
            $invoice = Invoice::create([
                'invoice_no'       => $invoiceNo,
                'issued_at'        => now(),
                'status'           => $status,
                'customer_id'      => $data['customer_id'] ?? null,
                'client_id'        => $data['client_id'] ?? null,
                'cashier_user_id'  => $cashierUserId,
                'payment_method'   => $paymentMethod,
                'due_date'         => $data['due_date'] ?? null,
                'subtotal_amount'  => $subtotal,
                'discount_amount'  => $discountAmount,
                'tax_amount'       => $taxAmount,
                'total_amount'     => $totalAmount,
                'paid_amount'      => ($status === Invoice::STATUS_PAID) ? $totalAmount : 0,
                'notes'            => $data['notes'] ?? null,
            ]);

            // Create invoice items and stock movements
            foreach ($invoiceItems as $itemData) {
                $invoiceItem = $invoice->items()->create($itemData);

                // Record stock movement (SALE = negative qty)
                StockService::recordMovement(
                    productId: $itemData['product_id'],
                    refType: StockMovement::REF_INVOICE,
                    refId: $invoice->id,
                    movementType: StockMovement::TYPE_SALE,
                    qtyChange: -1 * (int) $itemData['qty'],
                    userId: $cashierUserId,
                    notes: "Penjualan {$invoiceNo}",
                );
            }

            // Reload with relations
            $invoice->load('items', 'customer', 'cashier');

            return $invoice;
        });
    }

    /**
     * Void/cancel an invoice. Reverses stock movements.
     *
     * @param Invoice $invoice
     * @param int     $userId
     * @param string  $reason
     * @return Invoice
     *
     * @throws \RuntimeException
     */
    public static function voidInvoice(Invoice $invoice, int $userId, string $reason): Invoice
    {
        if ($invoice->isCancelled()) {
            throw new \RuntimeException('Invoice sudah dibatalkan sebelumnya.');
        }

        return DB::transaction(function () use ($invoice, $userId, $reason) {
            // Update invoice status
            $invoice->update([
                'status'        => Invoice::STATUS_CANCELLED,
                'cancelled_at'  => now(),
                'cancelled_by'  => $userId,
                'cancel_reason' => $reason,
            ]);

            // Reverse stock for each item
            foreach ($invoice->items as $item) {
                StockService::recordMovement(
                    productId: $item->product_id,
                    refType: StockMovement::REF_INVOICE,
                    refId: $invoice->id,
                    movementType: StockMovement::TYPE_SALE_VOID,
                    qtyChange: (int) $item->qty, // positive = return to stock
                    userId: $userId,
                    notes: "Void {$invoice->invoice_no}: {$reason}",
                );
            }

            $invoice->refresh();
            return $invoice;
        });
    }
}
