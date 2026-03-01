# Roadmap & Milestone

Acuan: PRD di `.prd/00-PRD-Pos-StokOpname-Invoicing.md`.

## Milestone M0 — Setup & Fondasi
**Output**: aplikasi siap develop dengan UI dasar Bootstrap + auth + layout.
- Setup env `.env`, DB, seed admin
- Auth (login/logout) + middleware role minimal
- Layout: navbar/sidebar, halaman list berbasis DataTables
- Komponen UI dasar: form input, modal konfirmasi, alert/toast

## Milestone M1 — MVP Master Data (Produk + Konsumen)
**Output**: data inti siap untuk invoice penjualan.
- Produk: CRUD + active/inactive + validasi SKU unik
- Input stok awal produk (cara sederhana)
- Konsumen: CRUD (walk-in default)

## Milestone M1.1 (Next) — Master Data Tambahan
- Kategori: CRUD + active/inactive
- Supplier: CRUD
- Klien: CRUD

## Milestone M2 — POS + Invoicing
**Output**: kasir bisa membuat transaksi, menghasilkan invoice, stok berkurang.
- Layar POS (keranjang, pencarian produk cepat)
- Hitung subtotal/diskon/pajak/total
- Generate nomor invoice unik + aman concurrency
- Simpan invoice + invoice items (snapshot)
- Print/view invoice (HTML; PDF opsional)

## Milestone M3 — MVP Stok dari Penjualan
**Output**: stok berkurang dari penjualan dan dapat dilihat stok akhir.
- Mekanisme pengurangan stok saat invoice dibuat
- Tampilkan stok on hand di master produk

## Milestone M3.1 (Next) — Ledger Stok + Penyesuaian
- Stock movement table + service pencatat movement
- Penyesuaian stok manual (Admin) + audit

## Milestone M4 — Stok Opname (Next)
**Output**: opname create→submit→approve menghasilkan adjustment otomatis.
- Dokumen opname + item
- Snapshot qty sistem saat submit
- Approve membuat movement selisih

## Milestone M5 — Laporan Harian/Mingguan/Bulanan (Next)
**Output**: laporan sales summary + top items + stok.
- Sales summary periodik (paid only)
- Sales detail (per invoice)
- Top items
- Stock on hand
- Stock movement report

## Milestone Next (Fase Berikutnya, sesuai PRD)
- Retur penjualan
- Receiving/purchase-in dari supplier
- Multi-lokasi
- Export CSV/PDF untuk laporan
