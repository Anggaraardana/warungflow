# Skenario Pengujian (Black-Box Testing) — WarungFlow

Dokumentasi *test case* untuk menguji seluruh modul aplikasi sebelum demo atau rilis.

## 1. Modul Kelola Menu (`modules/menu/index.php`)
- **TC-M01**: Tambah menu baru (`Soto Ayam`, `15000`) → Tampil di tabel menu & kasir.
- **TC-M02**: Tambah menu harga `0` → Ditolak validasi.
- **TC-M03**: Edit harga menu → Harga baru tampil di kasir.
- **TC-M04**: Klik badge `Tersedia` → Berubah jadi `Habis` & hilang dari kasir.
- **TC-M05**: Hapus menu yang sudah pernah dipesan → Ditolak oleh `ON DELETE RESTRICT`.

## 2. Modul Input Pesanan Kasir (`modules/orders/input.php`)
- **TC-K01**: Submit dengan semua porsi `0` → Tombol `Simpan Pesanan` terkunci (`disabled`).
- **TC-K02**: Klik `+` pada 2 menu → Total harga & porsi otomatis terhitung.
- **TC-K03**: Kurangi porsi sampai `0` → Kolom catatan disembunyikan & dikosongkan.
- **TC-K04**: Simpan pesanan valid → Masuk ke `orders` & `order_items`, redirect ke dapur.
- **TC-K05**: Input nama `<script>alert(1)</script>` → Aman (ditangani `htmlspecialchars`).

## 3. Modul Antrean Dapur (`modules/orders/dapur.php`)
- **TC-D01**: Pesanan terlama (`#A03`) tampil lebih dulu dari `#A04` (FIFO).
- **TC-D02**: Catatan khusus tampil jelas di bawah nama menu.
- **TC-D03**: Klik **Selesai Masak** → Status berubah jadi `Selesai` & kartu hilang dari antrean.
- **TC-D04**: Semua pesanan selesai → Muncul pesan antrean kosong.

## 4. Modul Rekap Omzet (`modules/laporan/omzet.php`)
- **TC-L01**: Hanya pesanan berstatus `Selesai` yang dihitung dalam omzet.
- **TC-L02**: Rentang tanggal kosong → Menampilkan `Rp 0` tanpa error `NULL`.
- **TC-L03**: Daftar 5 menu terlaris diurutkan dari porsi terjual terbanyak.
- **TC-L04**: Parameter URL tanggal aman dari SQL Injection (menggunakan *Prepared Statement*).
