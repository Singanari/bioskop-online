# Sistem Bioskop Online

Sistem manajemen bioskop online yang dibangun dengan PHP dan MySQL. Aplikasi ini memungkinkan pengguna untuk melihat film, memesan tiket, dan mengelola jadwal bioskop.

## Fitur

### User
- Melihat daftar film yang tersedia
- Melihat jadwal pemutaran film
- Memesan tiket bioskop
- Melihat riwayat pemesanan
- Mengelola profil pengguna
- Cetak tiket

### Admin
- Manajemen film (tambah, edit, hapus)
- Manajemen jadwal pemutaran
- Manajemen kursi dan pemesanan
- Laporan penjualan tiket
- Manajemen user

## Teknologi yang Digunakan

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Framework CSS**: Bootstrap
- **Library**: FPDF (untuk cetak tiket)

## Instalasi

1. Clone repository ini
```bash
git clone https://github.com/username/bioskop-online.git
```

2. Import database
- Buka phpMyAdmin
- Buat database baru
- Import file `database/kelompok.sql`

3. Konfigurasi database
- Edit file `config/database.php`
- Sesuaikan host, username, password, dan nama database

4. Jalankan di web server
- Pastikan XAMPP/WAMP sudah terinstall
- Pindahkan folder ke htdocs
- Akses melalui browser

## Struktur Database

### Tabel Utama
- `pengguna` - Data pengguna
- `film` - Data film
- `jadwal` - Jadwal pemutaran
- `kursi` - Data kursi
- `pemesanan` - Data pemesanan tiket

## Screenshot

[Tambahkan screenshot aplikasi di sini]

## Kontribusi

Silakan berkontribusi dengan membuat pull request atau melaporkan bug melalui issues.

## Lisensi

Project ini menggunakan lisensi MIT. 