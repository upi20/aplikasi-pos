# Alur Proses — MVP (Penjualan/Invoice, Stok, Konsumen) + Next

## 1) Alur Penjualan (MVP)
### Aktor
Kasir (atau Admin).

### Pre-kondisi
- Kasir login.
- Produk aktif tersedia.

### Langkah
1. Kasir membuka layar POS.
2. Kasir mencari produk (SKU/nama/barcode) dan menambahkan ke keranjang.
3. Kasir mengubah qty per item (validasi stok jika `strict_stock=true`).
4. (Opsional) Kasir memilih **konsumen** (atau default “Walk-in”).
5. (Next) Kasir memilih **klien** jika transaksi ditagihkan (B2B).
6. Sistem menghitung subtotal, diskon, pajak, total.
7. Kasir memilih metode bayar:
   - `CASH`
   - `TRANSFER`
   - `QR`
   - `CARD`
   - (Opsional MVP) `TEMPO` (Unpaid, jatuh tempo)
8. Kasir konfirmasi.
9. Sistem:
   - Membuat record **Invoice** dan **InvoiceItem** (snapshot harga, qty, diskon).
   - Mengurangi stok (membuat **StockMovement** bertipe `SALE`).
   - Menetapkan status invoice: `PAID` jika paid saat itu, `UNPAID` jika tempo (bila fitur tempo dipakai).
10. Sistem menampilkan invoice (HTML/PDF) untuk cetak/kirim.

### Post-kondisi
- Stok berkurang sesuai qty.
- Invoice memiliki nomor unik.
- Audit log tersimpan.

### Aturan penting
- Harga pada invoice item adalah snapshot dan tidak ikut berubah jika harga produk berubah setelahnya.
- Void/cancel transaksi tidak boleh menghapus data; hanya update status dan membuat reversal stock movement (lihat “Void”).

## 2) Void/Cancel Invoice (MVP minimal)
- Hanya Admin (atau Kasir dengan izin) dapat void.
- Wajib alasan.
- Sistem membuat reversal stock movement (`ADJUSTMENT` atau `SALE_VOID`) untuk mengembalikan stok.
- Invoice menjadi `CANCELLED` dan tidak dihitung sebagai omzet.

## 3) Alur Kelola Produk & Stok (MVP)
### Update stok melalui dokumen
Stok berubah hanya dari:
- Penjualan (MVP)
- (Next) Penyesuaian stok manual
- (Next) Stok opname (Approved)
- (Next) Penerimaan barang dari supplier

### Penyesuaian Stok Manual (Next)
- Dokumen “Stock Adjustment” berisi: produk, qty perubahan (+/-), alasan.
- Setelah disubmit, sistem menambahkan StockMovement bertipe `ADJUSTMENT`.

## 4) Alur Stok Opname (Next)
### Aktor
Gudang/Admin.

### Status
- `DRAFT`: bisa input/ubah item opname.
- `SUBMITTED`: data terkunci, menunggu approval.
- `APPROVED`: sistem membuat penyesuaian stok.
- `CANCELLED`: dibatalkan, tanpa efek stok.

### Langkah
1. Gudang membuat dokumen stok opname (tanggal, catatan).
2. Sistem mengisi daftar produk (opsional) atau user memilih produk yang dihitung.
3. Gudang input qty fisik.
4. Sistem menampilkan:
   - Qty sistem saat pembuatan (atau saat submit; pilih salah satu di implementasi)
   - Selisih (fisik - sistem)
5. Gudang submit (`SUBMITTED`).
6. Admin approve (`APPROVED`).
7. Sistem membuat StockMovement bertipe `STOCK_OPNAME` (atau `ADJUSTMENT` dengan referensi opname) sebesar selisih untuk setiap produk.

### Keputusan implementasi (disarankan)
- Qty “sistem” yang dibandingkan diambil saat **SUBMITTED** (lebih adil untuk menghindari perubahan stok di tengah input).
- Setelah SUBMITTED, dokumen terkunci; jika ada salah input, buat dokumen koreksi baru.

## 5) Penomoran Invoice
### Kebutuhan
- Unik.
- Tidak berubah.
- Aman untuk concurrency.

### Format (proposal sederhana)
`INV-YYYYMM-XXXXXX`
- `YYYYMM` = tahun & bulan transaksi
- `XXXXXX` = sequence 6 digit per bulan

### Aturan
- Sequence di-reset setiap bulan.
- Constraint unik di DB untuk `invoice_no`.
- Generate menggunakan table sequence + transaksi DB/locking.

## 6) Laporan Periodik (Next)
- Harian: rentang [00:00:00, 23:59:59] sesuai timezone aplikasi.
- Mingguan: ISO week (Senin–Minggu).
- Bulanan: 1–akhir bulan.
