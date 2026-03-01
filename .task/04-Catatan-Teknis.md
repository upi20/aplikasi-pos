# Catatan Teknis (Stack Sederhana)

Acuan: PRD di `.prd/*`.

## 1) Stack UI
- Bootstrap 5 untuk layout dan komponen.
- jQuery untuk interaksi sederhana.
- DataTables untuk halaman list/report.
- Plugin jQuery tambahan seperlunya (hindari over-scope):
  - Autocomplete/select2 untuk pencarian produk/konsumen (opsional)
  - Date picker untuk filter laporan

## 2) Pola Halaman List (CRUD)
- Semua master data (kategori/produk/supplier/konsumen/klien) menggunakan pola:
  - Index: DataTables (server-side jika data besar)
  - Create/Edit: Blade form + validation
  - Delete: soft delete atau hard delete; jika hard delete, pastikan constraint tidak mematahkan data transaksi.

## 3) DataTables: Server-side vs Client-side
- Client-side cukup untuk data kecil (<= ~1.000 row).
- Server-side disarankan untuk:
  - Produk (bisa ribuan SKU)
  - Invoice list & laporan
  - Stock movements

## 4) Invoice Numbering (Concurrency)
- Implement sequence per bulan (`YYYYMM`).
- Gunakan transaksi DB dan row-level lock pada record sequence.
- Wajib unique constraint `invoices.invoice_no`.

Contoh format:
- `INV-202603-000001`

## 5) Snapshot Harga & Nama Item
- Invoice item wajib menyimpan:
  - `product_sku_snapshot`, `product_name_snapshot`, `unit_price_snapshot`
- Jangan render invoice dari master product (karena bisa berubah).

## 6) Ledger Stok: Satu-satunya Sumber Perubahan
- Hindari update stok langsung tanpa movement.
- Semua stok keluar/masuk dibuat dengan `StockService::recordMovement`.

Opsi implementasi stok on hand:
1) **Hitung dari ledger** (paling aman, lebih berat query)
2) **Denormalized field** `products.stock_on_hand` diupdate setiap movement (lebih cepat, perlu disiplin transaksi)

Untuk stack sederhana + performa, opsi (2) biasanya lebih praktis.

## 7) Stok Opname: Snapshot Saat Submit
- Simpan `system_qty_snapshot` saat status berubah ke SUBMITTED.
- Setelah SUBMITTED, dokumen terkunci.
- Saat APPROVED, buat movement selisih (diff_qty).

## 8) Laporan: Sumber Kebenaran
- Omzet gunakan `invoices.total_amount`.
- Filter default hanya `status=PAID`.
- Periode mingguan pakai ISO week (Senin–Minggu).

## 9) Validasi Penting
- SKU unik.
- Qty item transaksi > 0.
- Jika metode bayar TEMPO: due_date wajib.
- Jika strict stock aktif: qty tidak boleh melebihi stok.
