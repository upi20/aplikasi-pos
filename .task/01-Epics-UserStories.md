# Epics & User Stories

Format ID: `E#` untuk epic, `US#` untuk user story.

## E0 — Setup, Auth, Role
**MVP**
- **US0.1**: Sebagai admin, saya bisa login/logout agar akses sistem aman.
- **US0.2**: Sebagai admin, saya bisa membuat user kasir/gudang agar akses dibatasi.
- **US0.3**: Sebagai admin, saya bisa menetapkan role (Admin/Kasir/Gudang) agar hak akses jelas.

## E1 — Master Kategori
**Next**
- **US1.1**: Sebagai admin, saya bisa membuat/mengubah/menghapus kategori.
- **US1.2**: Sebagai admin, saya bisa menonaktifkan kategori agar tidak dipakai untuk input baru.

## E2 — Master Produk & Stok Dasar
**MVP**
- **US2.1**: Sebagai admin, saya bisa CRUD produk (SKU, nama, kategori, unit, harga jual) agar siap ditransaksikan.
- **US2.2**: Sebagai admin, SKU harus unik agar tidak membingungkan pencarian.
- **US2.3**: Sebagai admin, saya bisa mengaktif/nonaktifkan produk agar produk lama tidak dijual.

## E3 — Master Supplier
**Next**
- **US3.1**: Sebagai admin, saya bisa CRUD supplier untuk referensi pengadaan.

## E4 — Master Konsumen
**MVP**
- **US4.1**: Sebagai admin/kasir, saya bisa CRUD konsumen agar invoice bisa atas nama pelanggan.
- **US4.2**: Sebagai kasir, saya bisa transaksi tanpa memilih konsumen (walk-in).

## E5 — Master Klien (B2B)
**Next**
- **US5.1**: Sebagai admin/kasir, saya bisa CRUD klien agar invoice bisa ditagihkan ke perusahaan/akun.

## E6 — POS (Keranjang & Checkout)
**MVP**
- **US6.1**: Sebagai kasir, saya bisa mencari produk cepat dan menambahkannya ke keranjang.
- **US6.2**: Sebagai kasir, saya bisa mengubah qty dan menghapus item dari keranjang.
- **US6.3**: Sebagai kasir, sistem menghitung subtotal/diskon/pajak/total otomatis.
- **US6.4**: Sebagai kasir, saya bisa memilih metode bayar (cash/transfer/qr/card/tempo).

**Next**
- Retur penjualan.

## E7 — Invoicing (Nomor, Snapshot, Status)
**MVP**
- **US7.1**: Sebagai kasir, setelah checkout saya mendapat nomor invoice unik.
- **US7.2**: Sebagai sistem, invoice menyimpan snapshot nama & harga item saat transaksi.
- **US7.3**: Sebagai kasir, saya bisa melihat/print invoice.
- **US7.4**: Sebagai kasir, untuk metode TEMPO invoice berstatus UNPAID dan punya due_date.

## E8 — Ledger Stok (Stock Movements)
**MVP (minimal)**
- **US8.1**: Sebagai sistem, setiap transaksi penjualan mengurangi stok produk.

**Next**
- **US8.2**: Sebagai admin, saya bisa melihat histori pergerakan stok (ledger).

## E9 — Penyesuaian Stok Manual
**Next**
- **US9.1**: Sebagai admin, saya bisa membuat penyesuaian stok (+/-) dengan alasan.
- **US9.2**: Sebagai sistem, penyesuaian stok tercatat di ledger dan audit.

## E10 — Stok Opname
**Next**
- **US10.1**: Sebagai gudang, saya bisa membuat dokumen stok opname (draft).
- **US10.2**: Sebagai gudang, saya bisa input qty fisik per produk.
- **US10.3**: Sebagai sistem, saat submit sistem menyimpan snapshot qty sistem.
- **US10.4**: Sebagai admin, saya bisa approve opname agar sistem membuat penyesuaian stok otomatis.

## E11 — Laporan
**Next**
- **US11.1**: Sebagai owner/admin, saya bisa melihat laporan penjualan harian.
- **US11.2**: Sebagai owner/admin, saya bisa melihat laporan penjualan mingguan (ISO week).
- **US11.3**: Sebagai owner/admin, saya bisa melihat laporan penjualan bulanan.
- **US11.4**: Sebagai owner/admin, saya bisa melihat top items per periode.
- **US11.5**: Sebagai owner/admin, saya bisa melihat stok on hand.
- **US11.6**: Sebagai owner/admin, saya bisa melihat stock movement per periode.

**Next**
- Export CSV/PDF laporan.
