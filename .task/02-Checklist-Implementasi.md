# Checklist Implementasi (Laravel 12 + Bootstrap 5 + jQuery + DataTables)

Checklist ini fokus MVP sesuai PRD. Gunakan sebagai task harian.

## A) Setup & Fondasi
- [ ] Setup env lokal: `.env`, koneksi DB, `APP_TIMEZONE=Asia/Jakarta`
- [ ] Setup auth (Laravel starter yang dipakai proyek) + halaman login
- [ ] Role minimal: Admin/Kasir/Gudang
- [ ] Middleware/Policy dasar untuk membatasi akses menu
- [ ] Layout Bootstrap: navbar/sidebar + breadcrumbs
- [ ] Komponen UI: alert/flash message, modal konfirmasi delete, form validation feedback
- [ ] DataTables base init (global): paging, search, responsive (jika dipakai)

## B) Master Data — Kategori
Next (bila MVP super-minimal)
Backend
- [ ] Migration `categories`: name(unique), is_active
- [ ] Model `Category` + factory/seed (opsional)
- [ ] Controller CRUD + validation
- [ ] Routes + policy
Frontend
- [ ] Halaman list kategori (DataTables)
- [ ] Form create/edit

## C) Master Data — Produk
Backend
- [ ] Migration `products`: sku(unique), name, category_id, unit, sell_price, cost_price(nullable), is_active
- [ ] (Keputusan) Simpan `stock_on_hand` di products (denormalized) atau hitung dari ledger
- [ ] Model `Product` + relation category
- [ ] Controller CRUD + validation (SKU unik)
Frontend
- [ ] List produk (DataTables) + filter kategori (opsional)
- [ ] Form produk

## D) Master Data — Supplier
Next
Backend
- [ ] Migration `suppliers`: name, phone/email/address/notes, is_active
- [ ] CRUD controller + validation
Frontend
- [ ] List & form supplier (DataTables)

## E) Master Data — Konsumen (Customer)
Backend
- [ ] Migration `customers`: name, phone/email/address/notes, is_active
- [ ] CRUD controller + validation
Frontend
- [ ] List & form konsumen
- [ ] Pencarian konsumen di POS (autocomplete/select2 bila dibolehkan)

## F) Master Data — Klien (Client)
Next
Backend
- [ ] Migration `clients`: name, phone/email/address/notes, is_active
- [ ] CRUD controller + validation
Frontend
- [ ] List & form klien
- [ ] Pilih klien di POS (optional)

## G) Ledger Stok (Fondasi Stok)
MVP minimal: stok berkurang saat penjualan dan stok on hand tampil di master produk. Ledger lengkap bisa Next.
Backend
- [ ] Migration `stock_movements`: product_id, ref_type, ref_id, movement_type, qty_change, occurred_at, created_by_user_id, notes
- [ ] Service `StockService::recordMovement(...)`
- [ ] (Jika denormalized) update `products.stock_on_hand` dalam transaksi DB saat movement dibuat
- [ ] Query util untuk `getOnHand(product_id)`
Frontend
- [ ] Halaman stock movement report (DataTables server-side)

## H) POS + Invoicing
### H1) Struktur data invoice
Backend
- [ ] Migration `invoices`: invoice_no(unique), issued_at, status, customer_id nullable, client_id nullable, cashier_user_id, payment_method, due_date nullable, subtotal/discount/tax/total
- [ ] Migration `invoice_items`: invoice_id, product_id, sku/name snapshot, unit_price snapshot, qty, discount_amount, line_total
- [ ] Model relation: Invoice->items, InvoiceItem->product

### H2) Penomoran invoice (aman concurrency)
Backend
- [ ] Buat table sequence mis. `invoice_sequences` (year_month, last_number)
- [ ] Implement generator nomor `INV-YYYYMM-XXXXXX` dengan transaction + row locking
- [ ] Tambah unique constraint pada `invoices.invoice_no`

### H3) Checkout POS
Backend
- [ ] POS Controller: validate request items, qty>0
- [ ] Hitung subtotal/diskon/pajak/total di server (jangan percaya client)
- [ ] Simpan invoice + items (snapshot)
- [ ] Record stock movements `SALE` per item (qty_change negatif)
- [ ] Status invoice: `PAID` vs `UNPAID` (TEMPO)
Frontend (Bootstrap + jQuery)
- [ ] Halaman POS: search produk + add to cart
- [ ] Keranjang: edit qty, remove item
- [ ] Ringkasan total: subtotal/diskon/pajak/total
- [ ] Pilih payment method + due_date jika TEMPO
- [ ] Submit checkout via POST

### H4) View/Print Invoice
- [ ] Blade invoice template (ringkas, siap print)
- [ ] Route show invoice by id
- [ ] Pastikan template menampilkan snapshot item

## I) Penyesuaian Stok Manual
Next
Backend
- [ ] Migration `stock_adjustments` + `stock_adjustment_items` (atau langsung movement + ref)
- [ ] Flow create→submit (minimal)
- [ ] Record movement `ADJUSTMENT` per item
Frontend
- [ ] Form adjustment + list historinya

## J) Stok Opname
Next
Backend
- [ ] Migration `stock_opnames`: status, counted_at, submitted_at, approved_at, created_by, approved_by, notes
- [ ] Migration `stock_opname_items`: product_id, system_qty_snapshot, physical_qty, diff_qty
- [ ] Flow: create draft → input items → submit (lock snapshot) → approve (create movements)
- [ ] Locking: setelah SUBMITTED tidak bisa edit
Frontend
- [ ] List dokumen opname (DataTables)
- [ ] Form input fisik (bulk input sederhana)
- [ ] Tombol submit & approve (role-based)

## K) Laporan
Next
Backend
- [ ] Service/report query untuk sales summary (paid only)
- [ ] Query sales detail (DataTables)
- [ ] Query top items per periode
- [ ] Query stock on hand
Frontend
- [ ] Halaman laporan dengan tabs: Harian/Mingguan/Bulanan
- [ ] Input periode + render table (DataTables)

## L) Hardening (Minimum)
- [ ] Validasi & error handling konsisten (422 untuk form)
- [ ] Authorization check di setiap controller
- [ ] Logging untuk aksi kritikal (approve opname, adjustment)
- [ ] Seed data minimal untuk demo
