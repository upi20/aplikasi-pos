# Spesifikasi Laporan (Next) — Harian, Mingguan, Bulanan

Dokumen ini adalah rujukan **fase berikutnya (Next)**. MVP saat ini berfokus pada stok, konsumen, dan penjualan invoice.

## 1) Prinsip Umum
- Semua laporan menggunakan timezone aplikasi (mis. Asia/Jakarta).
- Laporan default hanya menghitung invoice dengan status **`PAID`**.
- Invoice `CANCELLED` tidak masuk laporan.
- Jika ada status `UNPAID`, tampilkan terpisah di laporan piutang (fase berikutnya), atau abaikan untuk MVP.

## 2) Parameter Periode
### Harian
- Input: `date` (YYYY-MM-DD)
- Range: `date 00:00:00` s/d `date 23:59:59`

### Mingguan
- Input: `year`, `iso_week`
- Range: Senin 00:00:00 s/d Minggu 23:59:59 (ISO week)

### Bulanan
- Input: `year`, `month`
- Range: hari-1 00:00:00 s/d akhir bulan 23:59:59

## 3) Laporan Penjualan Ringkas (Summary Sales)
### Tujuan
Melihat performa omzet dan jumlah transaksi pada periode.

### Kolom minimal
- `period_label`
- `invoice_count`
- `item_qty_sum` (total qty semua invoice items)
- `gross_sales` = sum(subtotal)
- `discount_total` = sum(discount_amount)
- `tax_total` = sum(tax_amount)
- `net_sales` = sum(total_amount)
- `avg_basket` = net_sales / invoice_count

### Aturan
- `subtotal_amount`, `discount_amount`, `tax_amount`, `total_amount` diambil dari table invoice untuk konsistensi snapshot.

## 4) Laporan Penjualan Detail (Sales Detail)
### Tujuan
Audit transaksi per invoice.

### Kolom minimal
- `invoice_no`, `issued_at`, `cashier`, `customer`, `client`
- `payment_method`, `status`, `subtotal`, `discount`, `tax`, `total`

### Filter
- Periode
- (opsional) kasir
- (opsional) metode bayar

## 5) Laporan Produk Terjual (Top Items)
### Tujuan
Mengetahui produk yang paling banyak terjual dan kontribusi omzet.

### Kolom minimal
- `product_id`, `product_sku` (snapshot), `product_name` (snapshot)
- `qty_sold` = sum(invoice_items.qty)
- `revenue` = sum(invoice_items.line_total)

### Catatan
Jika ada perubahan nama/SKU produk, laporan tetap menampilkan snapshot pada invoice item.

## 6) Laporan Margin (opsional jika cost_price tersedia)
### Tujuan
Mengestimasi profit kotor.

### Rumus (estimasi)
- `cogs_estimate` = sum(invoice_items.qty * products.cost_price)
  - Asumsi: menggunakan cost_price saat ini (bukan snapshot) untuk MVP.
- `gross_profit_estimate` = `revenue - cogs_estimate`

### Risiko
- Estimasi bisa berubah jika cost_price berubah. Untuk akurasi tinggi perlu snapshot cost per item saat transaksi (fase berikutnya).

## 7) Laporan Stok (Stock On Hand)
### Tujuan
Menampilkan stok akhir saat ini.

### Kolom minimal
- `sku`, `product_name`, `category`, `stock_on_hand`
- (opsional) `stock_value_estimate` = stock_on_hand * cost_price

### Aturan
- Jika sistem memakai ledger `stock_movements`, maka `stock_on_hand` = sum(qty_change) dari awal.
- Untuk performa, boleh materialize ke kolom `products.stock_on_hand` dan di-update setiap movement.

## 8) Laporan Pergerakan Stok (Stock Movement)
### Tujuan
Melihat histori keluar/masuk stok.

### Kolom minimal
- `occurred_at`, `product_sku`, `product_name`
- `movement_type`, `qty_change`, `ref_type`, `ref_id`, `actor`, `notes`

### Filter
- periode
- produk
- movement_type

## 9) Laporan Penyesuaian Stok (Adjustment & Opname)
### Tujuan
Memantau selisih dan koreksi stok.

### Kolom minimal
- `opname_no` / `ref_id`
- `approved_at`, `approved_by`
- total penyesuaian per dokumen: sum(abs(diff_qty))
- breakdown per produk (opsional)

## 10) Konsistensi Angka
- `net_sales` dari `invoices.total_amount` adalah sumber kebenaran.
- Semua agregasi harus konsisten dengan filter status.
