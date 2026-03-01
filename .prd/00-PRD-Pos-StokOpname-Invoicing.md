# PRD — POS Sederhana + Stok Opname + Invoicing

## 1) Ringkasan
Produk ini adalah aplikasi penjualan sederhana dengan invoicing transaksi dan pengelolaan stok produk. Pada tahap awal (MVP), fokusnya adalah: **stok produk**, **master konsumen**, dan **penjualan + invoice**.

Catatan perubahan scope (berdasarkan rancangan client): alur besar nantinya mengikuti pola pembukuan (beli/jual/biaya + saldo kas) dan stok opname, namun modul pembukuan lengkap serta stok opname **ditunda ke fase berikutnya**.

Dokumen ini mendeskripsikan kebutuhan produk (PRD) untuk diimplementasikan pada codebase saat ini.

## 2) Tujuan & Metrix Keberhasilan
### Tujuan
- Mempercepat transaksi penjualan di kasir (POS) dan menghasilkan invoice/nota yang konsisten.
- Menjaga akurasi stok melalui pencatatan pergerakan stok dan stok opname.
- Memudahkan pengelolaan master data (produk, kategori, supplier, konsumen, klien).
- Menyediakan laporan periodik untuk monitoring operasional.

### Metrix (indikatif)
- Waktu rata-rata membuat transaksi ≤ 60 detik untuk transaksi sederhana (≤ 3 item).
- Selisih stok setelah stok opname turun (target internal, mis. < 2% per bulan).
- 0 invoice duplikat nomor dalam 1 lokasi/tenant.

## 3) Persona & Hak Akses (Role)
- **Owner/Admin**: kelola semua data, lihat semua laporan, otorisasi koreksi.
- **Kasir**: buat transaksi, cetak/kirim invoice, proses retur/void (bila diizinkan).
- **Gudang**: kelola stok masuk/keluar, stok opname, lihat laporan stok.
- **Akuntansi (opsional)**: akses laporan transaksi & export.

Catatan: detail implementasi RBAC bisa minimal untuk MVP (Admin + Kasir + Gudang).

## 4) Ruang Lingkup
### In-scope (MVP — wajib)
1. **Master Produk (stok dasar)**
   - CRUD produk (SKU, nama, satuan, harga jual, status aktif).
   - Stok per produk (qty on hand).
   - Histori pergerakan stok minimal dari penjualan (ledger sederhana).
   - Catatan: kategori produk boleh ditunda jika ingin MVP super-minimal.

2. **Master Konsumen**
   - CRUD konsumen (nama, telepon/email, alamat, catatan).
   - Transaksi bisa tanpa memilih konsumen (default “Walk-in”).

3. **Penjualan + Invoicing**
   - Buat invoice penjualan: pilih produk, qty, harga (snapshots), total.
   - Generate nomor invoice unik dan immutable.
   - Status invoice minimal: `PAID` dan `CANCELLED` (opsional `UNPAID/TEMPO` jika memang dibutuhkan sejak MVP).
   - Cetak/tampilkan invoice (HTML) untuk print.

4. **Operasional Admin (MVP)**
   - Seluruh input dilakukan oleh Admin terlebih dahulu (produk, stok awal, konsumen), baru kemudian transaksi.

### In-scope (Fase berikutnya / Next)
- **Kategori produk** (bila ditunda dari MVP)
- **Supplier** dan **Klien (B2B)**
- **Stok opname** + penyesuaian stok terstruktur
- **Laporan periodik** (harian/mingguan/bulanan) dan export
- **Pembukuan sederhana (Beli/Jual/Biaya + Saldo kas)** sesuai rancangan client

### Out-of-scope (tidak dikerjakan pada fase ini)
- Integrasi payment gateway, EDC, atau e-wallet otomatis.
- Multi-gudang/multi-lokasi kompleks (bisa jadi fase berikutnya).
- Purchase order lengkap (procurement workflow), approval berlapis.
- Akuntansi penuh (COA, jurnal otomatis detail).
- Promosi kompleks (bundling, buy X get Y, voucher).

## 5) Asumsi & Batasan
- Sistem menggunakan 1 mata uang default.
- Zona waktu dan format tanggal konsisten (mis. Asia/Jakarta).
- Untuk MVP, pajak dan diskon boleh dihilangkan atau dibuat sangat sederhana.
- Untuk MVP, sumber perubahan stok minimal adalah penjualan; modul koreksi/opname menyusul.

## 6) Definisi Istilah
- **Invoice**: dokumen transaksi penjualan berisi item, harga, pajak/diskon, total, status pembayaran.
- **Konsumen**: end-customer yang membeli.
- **Klien**: akun pihak yang ditagih (B2B) — bisa sama dengan konsumen, tetapi disimpan terpisah untuk fleksibilitas.
- **Stok opname**: proses menghitung stok fisik dan menyesuaikan stok sistem.

## 7) Kebutuhan Fungsional (High-level)
### 7.1 Produk & Stok
- Sistem menyimpan qty stok per produk.
- Sistem mengurangi stok saat invoice penjualan dibuat.
- Produk non-aktif tidak bisa ditransaksikan.

### 7.2 POS
- Pencarian produk cepat (SKU/nama/barcode jika ada).
- Validasi stok (opsional toggle): tidak boleh jual melebihi stok jika “strict stock” aktif.
- Simpan transaksi + item sebagai snapshot (harga saat itu).

### 7.3 Invoicing
- Nomor invoice otomatis, unik, berurutan per periode (format diputuskan di dokumen alur).
- Invoice menyimpan: pelanggan (konsumen), klien (opsional), kasir, waktu, metode bayar, subtotal, pajak, diskon, total, status.

### 7.4 Stok Opname (Next)
- Dokumen stok opname memiliki status: `DRAFT`, `SUBMITTED`, `APPROVED`, `CANCELLED`.
- Saat `APPROVED`, sistem membuat penyesuaian stok untuk setiap produk yang selisihnya ≠ 0.

### 7.5 Laporan (Next)
- Filter periode: harian (tanggal), mingguan (ISO week), bulanan (YYYY-MM).
- Export (CSV/PDF) menyusul.

## 8) Kebutuhan Non-Fungsional
- **Auditability**: perubahan penting (harga transaksi, penyesuaian stok) memiliki jejak: siapa, kapan, alasan.
- **Performance**: halaman POS harus responsif dengan katalog produk menengah (mis. 5–10k SKU).
- **Keamanan**: autentikasi wajib; otorisasi role.
- **Reliability**: nomor invoice tidak boleh bentrok meski ada concurrency.

## 9) Prioritas Rilis
### MVP (prioritas tertinggi)
- Master Produk (stok dasar) + input stok awal
- Master Konsumen
- Penjualan + Invoice (print)
- Pengurangan stok dari penjualan

### Next (fase berikutnya)
- Kategori produk (jika belum)
- Supplier, Klien (B2B)
- Stok opname + penyesuaian stok
- Laporan periodik
- Pembukuan sederhana (Beli/Jual/Biaya + Saldo kas)
- Retur penjualan, receiving/purchase-in, multi-lokasi, export

## 10) Risiko & Mitigasi
- **Duplikasi nomor invoice** → gunakan locking/sequence di DB dan constraint unik.
- **Koreksi stok tanpa jejak** → semua perubahan stok harus via dokumen movement.
- **Stok jadi negatif** → opsi strict stock + validasi.

## 11) Deliverable
- Modul backend (API / web) dan UI internal.
- Template invoice.
- Laporan periodik.
- Dokumen teknis: model data, alur, acceptance criteria (terpisah).
