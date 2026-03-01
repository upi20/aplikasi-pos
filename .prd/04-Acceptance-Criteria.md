# Acceptance Criteria — MVP (Stok + Konsumen + Invoice) + Next

## 1) Master Kategori (Next bila MVP super-minimal)
- **AC-CAT-01**: Admin dapat membuat kategori dengan nama unik.
- **AC-CAT-02**: Sistem menolak kategori dengan nama yang sama (case-insensitive jika memungkinkan).
- **AC-CAT-03**: Admin dapat menonaktifkan kategori; produk di kategori non-aktif tetap ada, tetapi kategori tidak muncul di pilihan default.

## 2) Master Produk
- **AC-PROD-01**: Admin dapat membuat produk dengan `sku` unik dan `sell_price` ≥ 0.
- **AC-PROD-02**: Sistem menolak SKU duplikat.
- **AC-PROD-03**: Produk non-aktif tidak dapat ditambahkan ke transaksi POS.
- **AC-PROD-04**: Perubahan `sell_price` tidak mengubah invoice yang sudah terbit.

## 3) Master Pihak Terkait
- **AC-PARTY-01 (MVP)**: Admin dapat CRUD konsumen.
- **AC-PARTY-02 (MVP)**: Transaksi dapat disimpan tanpa memilih konsumen (default walk-in).
- **AC-PARTY-03 (Next)**: Admin dapat CRUD supplier.
- **AC-PARTY-04 (Next)**: Admin dapat CRUD klien.

## 4) POS — Buat Transaksi + Invoice
### Scenario: Membuat invoice paid
- **AC-POS-01**: Kasir dapat membuat invoice dengan ≥ 1 item.
- **AC-POS-02**: Saat kasir konfirmasi, sistem menghasilkan `invoice_no` unik.
- **AC-POS-03**: Invoice memiliki total yang sesuai dengan penjumlahan item + pajak/diskon.
- **AC-POS-04**: Invoice dengan metode bayar selain TEMPO otomatis berstatus `PAID`.
- **AC-POS-05**: Sistem membuat stock movement `SALE` per item dengan `qty_change` negatif.

### Scenario: Membuat invoice tempo (unpaid)
- **AC-POS-06**: Jika metode bayar `TEMPO`, invoice berstatus `UNPAID` dan `due_date` wajib.
- **AC-POS-07**: Invoice `UNPAID` tetap mengurangi stok (kebijakan default) atau tidak (jika diputuskan berbeda). Keputusan harus konsisten di seluruh sistem.

### Scenario: Strict stock (opsional)
- **AC-POS-08**: Jika `strict_stock=true`, sistem menolak transaksi jika qty melebihi stok tersedia.

## 5) Invoice Rendering
- **AC-INV-01**: Sistem dapat menampilkan tampilan invoice yang memuat minimal: invoice_no, tanggal, item, qty, unit price, total.
- **AC-INV-02**: Data yang tampil adalah snapshot transaksi (nama item dan harga saat transaksi).

## 6) Ledger Stok
- **AC-STK-01**: Semua perubahan stok menghasilkan record `stock_movements`.
- **AC-STK-02**: Tidak ada endpoint/fitur yang langsung mengubah stok tanpa membuat movement.
- **AC-STK-03**: Pergerakan stok dapat difilter per produk dan periode.

## 7) Stok Opname (Next)
### Scenario: Membuat & submit opname
- **AC-OPN-01**: Gudang/Admin dapat membuat dokumen stok opname status `DRAFT`.
- **AC-OPN-02**: User dapat input `physical_qty` untuk produk yang dihitung.
- **AC-OPN-03**: Saat submit, sistem menyimpan `system_qty_snapshot` untuk tiap item.
- **AC-OPN-04**: Setelah `SUBMITTED`, item tidak dapat diubah.

### Scenario: Approve opname dan penyesuaian stok
- **AC-OPN-05**: Hanya Admin (atau role yang ditentukan) dapat approve.
- **AC-OPN-06**: Saat approve, sistem membuat stock movement untuk produk dengan selisih ≠ 0.
- **AC-OPN-07**: Stock movement terkait opname menyimpan reference ke dokumen opname.

## 8) Laporan (Next)
- **AC-RPT-01**: Laporan penjualan harian menampilkan total invoice `PAID` pada tanggal yang dipilih.
- **AC-RPT-02**: Laporan mingguan menggunakan ISO week (Senin–Minggu).
- **AC-RPT-03**: Laporan bulanan menghitung seluruh invoice `PAID` dalam bulan.
- **AC-RPT-04**: Angka `net_sales` laporan sama dengan sum `invoices.total_amount` untuk filter yang sama.

## 9) Audit & Konsistensi
- **AC-AUD-01**: Aksi approve opname dan void invoice (jika ada) tercatat dengan actor + timestamp.
- **AC-AUD-02**: `invoice_no` tidak dapat berubah setelah invoice dibuat.
