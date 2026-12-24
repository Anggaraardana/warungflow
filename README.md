# 🍜 WarungFlow — Sistem Kasir & Antrean Dapur Mini untuk UMKM Kuliner

**WarungFlow** adalah aplikasi web ringan berbasis PHP & MySQL yang dirancang untuk membantu warung makan dan kafe skala kecil mengelola pencatatan pesanan, memantau antrean dapur secara *real-time*, serta merekap omzet harian otomatis dari HP atau tablet.

Proyek ini dikembangkan sebagai studi kasus terpadu yang menggabungkan **Rekayasa Perangkat Lunak (RPL)**, **Manajemen Proyek IT (Agile/Scrum)**, dan **Technopreneurship**.

## ✨ Fitur Utama (MVP)
- **Input Pesanan Kasir (Mobile-Friendly):** Antarmuka cepat dengan tombol `+ / −`, kolom catatan khusus per menu, dan perhitungan total harga otomatis (*real-time* via JavaScript).
- **Validasi Harga Server-Side & Database Transaction:** Total pembayaran dihitung ulang di sisi server menggunakan `mysqli_begin_transaction()` untuk mencegah manipulasi harga dan menjaga integritas data.
- **Tampilan Antrean Dapur Otomatis:** Menampilkan pesanan berstatus `Diproses` berurutan dari yang paling lama masuk, dilengkapi fitur *auto-refresh* setiap 15 detik dan tombol **Selesai Masak**.
- **Kelola Daftar Menu (CRUD):** Tambah menu baru, edit harga/kategori, dan ubah status ketersediaan (`Tersedia` / `Habis`) dengan satu klik.
- **Rekap Omzet & 5 Menu Terlaris:** Filter laporan berdasarkan rentang tanggal, ringkasan total omzet, jumlah transaksi, rata-rata nilai pesanan, dan daftar 5 menu terlaris.

## 🚀 Cara Instalasi di Komputer Lokal (XAMPP)
1. Ekstrak folder `warungflow` ke dalam `C:/xampp/htdocs/`.
2. Nyalakan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu pilih `database/warungflow_schema.sql` dan klik **Go / Import**.
4. Buka `http://localhost/warungflow/` di browser.

## 🔐 Akun Demo (Data Dummy)
| Peran | Username | Password |
| :--- | :--- | :--- |
| **Pemilik** | `pemilik` | `123456` |
| **Kasir** | `kasir1` | `123456` |

## 👤 Pengembang
Dikembangkan oleh **Anggara Ardana Putra Pratama** — Mahasiswa Teknik Informatika, ITB Widya Gama Lumajang.
