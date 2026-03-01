# Rancangan Client — Konsep Pembukuan (Next)

Dokumen ini merangkum contoh pembukuan dari client (beli/jual/biaya + saldo) untuk menjaga konteks alur besar. **Modul ini bukan bagian MVP** saat ini.

## 1) Bentuk Data (berdasarkan contoh)
Kolom yang terlihat:
- `no`
- `tanggal`
- `uraian`
- `qty` (opsional)
- `barang` (opsional; terkait produk)
- `jenis` (enum): `beli`, `jual`, `biaya`
- `customer` (opsional; terkait konsumen)
- `pengeluaran` (nominal)
- `pemasukan` (nominal)
- `saldo` (running balance)

## 2) Interpretasi & Aturan
- `jual` umumnya menghasilkan `pemasukan` dan berkaitan dengan invoice.
- `beli` umumnya menghasilkan `pengeluaran` dan menambah stok (fase berikutnya).
- `biaya` adalah pengeluaran operasional yang tidak mengubah stok.
- `saldo` dihitung sebagai running balance:
  - saldo_n = saldo_(n-1) + pemasukan - pengeluaran

## 3) Relasi ke Modul MVP
- Transaksi **penjualan invoice** (MVP) bisa menjadi sumber otomatis entri `jual` di buku kas (Next).
- Pada MVP, pencatatan kas bisa tetap manual atau belum ada.

## 4) Analisa yang Diturunkan (dari rancangan)
- Rekap per periode:
  - total pemasukan (jual)
  - total pengeluaran (beli + biaya)
  - saldo akhir
- Rekap pembelian per SPPG/konsumen (sesuai istilah client) — perlu definisi entitas “SPPG” pada fase Next.

## 5) Catatan untuk Fase Next
Sebelum implementasi modul ini, perlu keputusan:
- Apakah `saldo awal` disimpan sebagai entri pertama per periode atau sebagai setting.
- Apakah penjualan otomatis membuat entri kas, atau tetap manual.
- Apakah pembelian (beli) terhubung ke supplier + penerimaan barang (stock-in).
