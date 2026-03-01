# Model Data (Konseptual) — MVP (Stok + Konsumen + Invoice) + Next

Dokumen ini adalah model data konseptual (bukan schema final). Tujuannya agar tim punya acuan entitas, field inti, dan relasi.

## 1) Entitas Master

### `categories` (Next bila MVP super-minimal)
- `id`
- `name` (unik)
- `is_active`
- timestamps

### `products`
- `id`
- `sku` (unik)
- `name`
- `category_id` (FK)
- `unit` (mis. pcs, box)
- `sell_price` (decimal)
- `cost_price` (decimal, opsional)
- `is_active`
- timestamps

Catatan: stok sebaiknya tidak disimpan “hanya” sebagai angka di products tanpa histori. Jika butuh performa, simpan `stock_on_hand` (denormalized) + tetap simpan ledger movement.

### `suppliers`
- `id`
- `name`
- `phone` (opsional)
- `email` (opsional)
- `address` (opsional)
- `notes` (opsional)
- `is_active`
- timestamps

### `customers` (konsumen)
- `id`
- `name`
- `phone` (opsional)
- `email` (opsional)
- `address` (opsional)
- `notes` (opsional)
- `is_active`
- timestamps

### `clients` (akun penagihan, B2B)
- `id`
- `name`
- `phone/email/address` (opsional)
- `notes` (opsional)
- `is_active`
- timestamps

## 2) Transaksi Invoice

### `invoices`
- `id`
- `invoice_no` (unik)
- `issued_at` (datetime)
- `status`: `DRAFT`, `UNPAID`, `PAID`, `CANCELLED`
- `customer_id` (nullable; default walk-in)
- `client_id` (nullable)
- `cashier_user_id` (FK users)
- `payment_method`: `CASH`, `TRANSFER`, `QR`, `CARD`, `TEMPO`
- `due_date` (nullable; wajib jika `TEMPO`)
- `subtotal_amount`
- `discount_amount` (opsional)
- `tax_amount` (opsional)
- `total_amount`
- `paid_amount` (opsional; untuk partial payment fase berikutnya)
- `notes` (opsional)
- timestamps

### `invoice_items`
- `id`
- `invoice_id` (FK)
- `product_id` (FK)
- `product_sku_snapshot`
- `product_name_snapshot`
- `unit_price_snapshot`
- `qty`
- `discount_amount` (opsional)
- `line_total`
- timestamps

## 3) Ledger Stok

### `stock_movements`
Ledger pergerakan stok (append-only idealnya).
- `id`
- `product_id` (FK)
- `ref_type` (mis. `INVOICE`, `STOCK_OPNAME`, `ADJUSTMENT`)
- `ref_id` (id dokumen terkait)
- `movement_type`: `SALE`, `ADJUSTMENT`, `STOCK_OPNAME`
- `qty_change` (decimal; negatif untuk keluar, positif untuk masuk)
- `occurred_at`
- `created_by_user_id`
- `notes` (alasan)
- timestamps

### (Opsional) `product_stocks`
Jika kelak multi-lokasi:
- `product_id`, `location_id`, `stock_on_hand`

## 4) Stok Opname (Next)

### `stock_opnames`
- `id`
- `opname_no` (unik, opsional)
- `status`: `DRAFT`, `SUBMITTED`, `APPROVED`, `CANCELLED`
- `counted_at` (date/datetime)
- `submitted_at` (nullable)
- `approved_at` (nullable)
- `created_by_user_id`
- `approved_by_user_id` (nullable)
- `notes`
- timestamps

### `stock_opname_items`
- `id`
- `stock_opname_id` (FK)
- `product_id` (FK)
- `system_qty_snapshot` (qty sistem saat submit)
- `physical_qty`
- `diff_qty` (physical - system)
- timestamps

## 5) Audit Log (opsional tapi disarankan)
Jika tidak memakai package audit:
### `audit_logs`
- `id`
- `actor_user_id`
- `action` (CREATE/UPDATE/APPROVE/VOID)
- `entity_type`
- `entity_id`
- `before` (json, opsional)
- `after` (json, opsional)
- `created_at`

## 6) Relasi Ringkas
- Category 1..n Product
- Invoice 1..n InvoiceItem
- Product 1..n InvoiceItem
- Product 1..n StockMovement
- StockOpname 1..n StockOpnameItem
- User 1..n Invoice (cashier)

## 7) Constraint & Indeks (high-level)
- Unik: `products.sku`, `invoices.invoice_no`, (opsional) `stock_opnames.opname_no`
- Indeks: `stock_movements(product_id, occurred_at)`, `invoices(issued_at, status)`, `invoice_items(product_id)`
