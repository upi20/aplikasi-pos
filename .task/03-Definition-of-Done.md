# Definition of Done (DoD)

Suatu user story/task dianggap selesai jika:

## Fungsional
- Requirement story terpenuhi sesuai PRD dan Acceptance Criteria di `.prd/04-Acceptance-Criteria.md`.
- Validasi input ada (server-side wajib) dan pesan error tampil di UI.
- Flow utama berhasil untuk data normal dan edge case umum (mis. qty 0, SKU duplikat, due_date kosong saat tempo).

## UI/UX (Bootstrap + jQuery)
- Halaman list menggunakan DataTables dan dapat search/sort/paging.
- Form create/edit memiliki feedback invalid (`is-invalid`) dan mempertahankan input saat error.
- Tombol aksi kritikal (delete/approve) punya konfirmasi.

## Data & Konsistensi
- Nomor invoice unik dan tidak berubah.
- Stok tidak dimodifikasi langsung; semua melalui ledger stock movements.
- Aksi kritikal tercatat (minimal created_by/approved_by + timestamp).

## Kualitas
- Tidak ada error PHP/JS di console/log saat menjalankan flow utama.
- Query laporan sesuai definisi (paid only, periode benar).
- Minimal ada test untuk komponen paling riskan bila memungkinkan (mis. generator invoice no, approve opname) — jika project sudah memakai PHPUnit.

## Keamanan
- Route terlindungi auth.
- Akses sesuai role (Admin vs Kasir vs Gudang).
