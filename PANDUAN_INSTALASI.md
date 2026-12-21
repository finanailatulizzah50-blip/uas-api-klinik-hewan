# Panduan Instalasi XAMPP

## 1. Persiapan
1. Instal XAMPP.
2. Aktifkan Apache dan MySQL dari XAMPP Control Panel.
3. Pastikan MySQL berjalan pada port 3306.

## 2. Basis Data
1. Buka `http://localhost/phpmyadmin`.
2. Pilih tab Import.
3. Pilih `database.sql`, gunakan charset UTF-8, lalu jalankan.
4. Pastikan database `klinik_hewan` berisi tabel `users`, `owners`, `pets`, dan `visits`.

## 3. Penempatan Source
Salin folder proyek ke:

`C:\xampp\htdocs\UAS_API_soal\`

Hindari menaruh API key pada folder source yang akan dikumpulkan.

## 4. Konfigurasi
1. Buat `config/.env` dari `config/.env.example`.
2. Isi DB_HOST, DB_PORT, DB_NAME, DB_USER, dan DB_PASSWORD.
3. Isi OMNIROUTE_API_KEY dan OMNIROUTE_MODEL hanya pada `.env`.
4. Gunakan OMNIROUTE_ENDPOINT tanpa diubah:
`https://omni.ib-center.com/v1/chat/completions`
5. Tambahkan `config/.env` dan `config/config.local.php` ke `.gitignore`.
6. Jangan tambahkan API key ke HTML, JavaScript, `database.sql`, atau file ZIP. Key hanya ditempatkan pada `config/.env`.

## 5. Kredensial Contoh
Database SQL berisi pengguna:
- `admin` / `Klinik2026!`
- `dokter` / `Klinik2026!`

Ganti kata sandi contoh sebelum demonstrasi atau gunakan PHP `password_hash()` untuk membuat hash baru.

## 6. Jalankan
Buka:

`http://localhost/UAS_API_soal/pages/login.php`
