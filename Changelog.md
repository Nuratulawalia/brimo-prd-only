# Changelog

Semua perubahan penting pada proyek ini dicatat di sini.

## [0.1.0] - 2026-12-18
### Ditambahkan
- Aplikasi web PHP 8 dengan database SQLite: 6 layar (Beranda, Pindai QRIS dan Konfirmasi, Transaksi Gagal, Cara Bayar Lain, Pembayaran Berhasil, Bantuan) sesuai `README.md`.
- Tabel `layanan_status`, `transaksi`, dan `laporan`, dengan data awal QRIS terganggu (perkiraan pulih 30 menit).
- Transaksi gagal dan transaksi pengganti tersimpan di database. Laporan bantuan tersimpan di tabel `laporan`.
### Catatan
- Versi ini dibangun hanya dari `README.md` (PRD), tanpa berkas UX Skill. Dipakai sebagai pembanding untuk versi PRD + UX Skill.

## Pra-rilis
- PRD awal dan kebutuhan UX-01 sampai UX-07 disusun pada Worksheet 8.
- Prototype klik berbasis HTML dibuat pada Worksheet 12.
