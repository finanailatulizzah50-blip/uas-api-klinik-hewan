# Naskah Presentasi dan Demonstrasi

Nama: Fina Nailatul Izzah  
NIM: 25781060  
Proyek: Sistem Klinik Hewan - PMI 1326

## Durasi
Sekitar 12-15 menit.

## Persiapan Sebelum Presentasi
1. Aktifkan Apache dan MySQL di XAMPP.
2. Pastikan database `klinik_hewan` sudah terimport.
3. Pastikan `config/.env` runtime berisi model dan API key.
4. Buka `http://localhost/UAS_API_soal/pages/login.php`.
5. Siapkan Postman.
6. Jangan membuka atau memperlihatkan isi file `.env` kepada dosen.
7. Gunakan data contoh atau data uji yang mudah dibaca.

---

## 1. Pembuka

**Mahasiswa:**

Assalamualaikum/Salam sehat, Bapak/Ibu dosen. Saya Fina Nailatul Izzah dengan NIM 25781060. Pada UAS Praktikum Pemrograman API ini, saya mengembangkan aplikasi Klinik Hewan sesuai percakapan calon pengguna.

Aplikasi ini dibangun menggunakan PHP Native, MySQL, HTML, CSS, JavaScript, dan Bootstrap. Database dijalankan melalui MySQL XAMPP, sedangkan integrasi AI menggunakan OmniRoute pada endpoint server.

Website tidak mencakup pembayaran, WhatsApp, atau akun pemilik karena keputusan tersebut tidak diminta dalam percakapan.

---

## 2. Menunjukkan Struktur dan Instalasi

**Mahasiswa:**

Pertama, saya akan membuka halaman login aplikasi.

**Aksi:**
Buka `http://localhost/UAS_API_soal/pages/login.php`.

**Keterangan:**
Sistem hanya dapat digunakan oleh petugas klinik. Pemilik hewan tidak memiliki akun. Terdapat dua peran yang sesuai kebutuhan: resepsionis dan dokter.

---

## 3. Login Resepsionis

**Mahasiswa:**

Saya masuk sebagai resepsionis.

**Aksi:**
- Nama pengguna: `admin`
- Kata sandi: `Klinik2026!`

**Keterangan:**
Kata sandi disimpan dalam bentuk hash, bukan teks biasa. Setelah login, session PHP dibuat dan pengguna diarahkan ke dashboard.

---

## 4. Dashboard

**Mahasiswa:**

Pada dashboard, petugas dapat melihat jumlah kunjungan hari ini, jumlah kunjungan aktif, jumlah darurat yang menunggu, dan daftar antrean terdekat.

Urutan antrean disusun berdasarkan:
1. Darurat berada paling atas.
2. Sedang berada setelah darurat.
3. Rendah berada setelah sedang.
4. Dalam tingkat yang sama, urutan mengikuti waktu kedatangan.

**Aksi:**
Tunjukkan tiga kartu dashboard dan tabel antrean.

---

## 5. Data Pasien Hewan

**Mahasiswa:**

Berikutnya, saya membuka menu Pasien Hewan. Menu ini digunakan untuk mencari hewan lama maupun menambahkan hewan baru beserta pemiliknya.

**Aksi:**
- Pilih menu Pasien Hewan.
- Cari nama `Milo`.
- Tunjukkan bahwa pencarian dapat menggunakan nama hewan, nama pemilik, atau nomor HP.

**Mahasiswa:**

Jika Milo ditemukan, petugas dapat melihat nama, jenis, umur, pemilik, dan nomor HP. Banyak hewan dapat memiliki nama yang sama, sehingga pencarian nomor HP pemilik menjadi penting.

**Aksi tambahan:**
- Klik Tambah Pasien.
- Contoh:
  - Nama pemilik: `Fina Prasetya`
  - Nomor HP: `081234560001`
  - Nama hewan: `Bobi`
  - Jenis: `Anjing`
  - Umur: `3`
- Klik Simpan.

**Mahasiswa:**

Data disimpan menggunakan prepared statement PDO. Nomor HP digunakan untuk mengenali pemilik ketika data pemilik sudah ada.

---

## 6. Pendaftaran Kunjungan dan Mode Manual

**Mahasiswa:**

Selanjutnya saya membuka menu Kunjungan & Antrean untuk mendaftarkan kunjungan baru.

**Aksi:**
- Klik Daftarkan Kunjungan.
- Pilih hewan `Bobi`.
- Masukkan keluhan:
  `Hewan muntah sejak pagi, tampak lemas, dan tidak mau makan.`
- Pilih urgensi manual misalnya `sedang` atau `darurat`.
- Centang peninjauan pengguna.
- Klik Simpan Kunjungan.

**Mahasiswa:**

Sebelum disimpan, petugas meninjau keluhan dan menentukan urgensi. Urgensi dapat dipilih manual sehingga pendaftaran kunjungan tidak tergantung pada AI.

---

## 7. Demonstrasi AI dan Peninjauan Pengguna

**Mahasiswa:**

Sekarang saya akan menggunakan AI untuk membantu merangkum keluhan.

**Aksi:**
- Isi keluhan baru.
- Klik `Minta bantuan ringkas & usul urgensi AI`.
- Tunjukkan ringkasan dan usulan urgensi.
- Ubahlah hasil jika diperlukan.
- Pilih urgensi final.
- Centang peninjauan.
- Simpan kunjungan.

**Mahasiswa:**

AI hanya membuat ringkasan dan mengusulkan tingkat urgensi. AI tidak memutuskan akhir dan tidak memberikan diagnosis atau nama obat. Petugas atau dokter harus meninjau hasil dan dapat mengubahnya sebelum disimpan.

Jika OmniRoute gagal, lambat, atau key tidak tersedia, aplikasi tetap dapat menyimpan kunjungan secara manual.

---

## 8. Chatbot Dashboard

**Mahasiswa:**

Aplikasi juga menyediakan chatbot AI yang dapat digunakan petugas.

**Aksi:**
- Klik tombol `AI` di pojok kanan bawah.
- Tanyakan: `Ringkas keluhan kucing muntah sejak pagi dan tampak lemas.`
- Tunjukkan respons.

**Mahasiswa:**

Chatbot dipanggil melalui backend PHP, bukan dari JavaScript. API key dan model disimpan pada `.env` server. Nilainya tidak ditampilkan di browser atau dikumpulkan dalam source.

---

## 9. Perubahan Status

**Mahasiswa:**

Pada tabel kunjungan, status dapat diubah menjadi menunggu, diperiksa, atau selesai.

**Aksi:**
- Pilih kunjungan baru.
- Klik `Diperiksa`.
- Tunjukkan status berubah.
- Klik `Selesai`.
- Tunjukkan kunjungan selesai tidak lagi dianggap kunjungan aktif.

**Mahasiswa:**

Status selesai atau batal tidak ikut ditampilkan sebagai antrean aktif.

---

## 10. Pembatalan Kunjungan

**Mahasiswa:**

Jika input kunjungan salah, kunjungan tidak dihapus permanen.

**Aksi:**
- Pilih kunjungan yang sudah diuji.
- Klik `Batal`.
- Masukkan alasan, misalnya:
  `Pemilik membatalkan kunjungan.`
- Tunjukkan status menjadi batal.

**Mahasiswa:**

Data kunjungan tetap tersimpan beserta alasan dan waktu pembatalan, sehingga riwayat tetap dapat ditelusuri. Tidak ada fitur hapus permanen.

---

## 11. Login sebagai Dokter

**Mahasiswa:**

Sekarang saya logout dan login sebagai dokter.

**Aksi:**
- Klik Keluar.
- Login dengan:
  - Nama pengguna: `dokter`
  - Kata sandi: `Klinik2026!`
- Tunjukkan dashboard dan menu kunjungan.

**Mahasiswa:**

Dokter dapat melihat dashboard dan mengelola status pemeriksaan. Resepsionis mengelola data pasien dan kunjungan.

---

## 12. Pengujian API dengan Postman

**Mahasiswa:**

Selain antarmuka, saya juga menyediakan API dan sudah menguji beberapa endpoint.

**Aksi:**
Jalankan Postman dengan urutan berikut:
1. Login.
2. Dashboard.
3. Cari hewan.
4. Tambah hewan.
5. Daftar kunjungan.
6. Ubah status kunjungan.
7. Batalkan kunjungan.
8. Logout.

**Endpoint login:**
```http
POST http://localhost/UAS_API_soal/api/auth/login
Content-Type: application/json
```

**Request:**
```json
{
  "username": "admin",
  "password": "Klinik2026!"
}
```

**Mahasiswa:**

Postman menyimpan cookie session setelah login. Endpoint lain memerlukan session login. Seluruh query database menggunakan prepared statement PDO.

---

## 13. Keamanan dan Penanganan Error

**Mahasiswa:**

Beberapa langkah keamanan dasar yang diterapkan adalah:
- Login dan session PHP.
- Password hashing dengan `password_hash`.
- Cookie session HTTPOnly dan SameSite.
- Hak akses berdasarkan peran.
- Validasi input pada frontend dan backend.
- Prepared statement untuk query database.
- Tidak menaruh API key pada JavaScript.
- Timeout dan penanganan HTTP error pada OmniRoute.
- Respons AI yang tidak valid ditolak.
- Pesan error tidak menampilkan detail internal database.

---

## 14. Penutup

**Mahasiswa:**

Kesimpulannya, aplikasi Klinik Hewan ini menyediakan pencatatan pasien, pencarian hewan dan pemilik, riwayat kunjungan, antrean berbasis urgensi, pembatalan kunjungan, login petugas, serta bantuan AI yang ditinjau pengguna.

Pembayaran, WhatsApp, dan akun pemilik tidak dibuat karena dibatalkan oleh calon pengguna dalam percakapan.

Demikian demonstrasi yang dapat saya sampaikan. Terima kasih.

---

# Pertanyaan dan Jawaban yang Mungkin Ditanyakan Dosen

## Mengapa AI tidak menentukan urgensi akhir?

**Jawaban:**
Karena percakapan menyatakan bahwa AI hanya mengusulkan. Steve dan dokter ingin petugas atau dokter tetap dapat mengubah hasil agar mesin tidak memutuskan secara otomatis.

## Apa yang terjadi jika AI gagal?

**Jawaban:**
Aplikasi menampilkan pesan kegagalan. Petugas tetap dapat memilih urgensi manual dan menyimpan kunjungan.

## Mengapa AI tidak boleh memberi diagnosis atau obat?

**Jawaban:**
Dokter mengatakan secara tegas bahwa diagnosis dan obat adalah urusan dokter. Oleh karena itu, prompt server membatasi AI hanya pada ringkasan keluhan dan usulan urgensi.

## Mengapa kunjungan tidak bisa dihapus?

**Jawaban:**
Ada kasus pemilik yang menganggap dirinya tidak pernah datang padahal pernah datang. Karena itu kunjungan tidak dihapus permanen, tetapi ditandai batal dan tetap tersimpan sebagai riwayat.

## Bagaimana prioritas antrean?

**Jawaban:**
Darurat paling atas, kemudian tingkat sedang dan rendah, sementara kunjungan dengan tingkat yang sama mengikuti urutan kedatangan.

## Siapa saja yang dapat login?

**Jawaban:**
Hanya petugas klinik. Tidak ada akun untuk pemilik hewan sesuai keputusan percakapan.

## Apa perbedaan resepsionis dan dokter?

**Jawaban:**
Dalam implementasi ini, resepsionis mengelola data pasien dan kunjungan. Dokter dapat melakukan seluruh fungsi pemeriksaan dan mengubah status kunjungan.

## Di mana API key disimpan?

**Jawaban:**
Hanya pada file `config/.env` di server. API key tidak ditulis pada JavaScript, HTML, database, atau source ZIP.

## Mengapa menggunakan PDO?

**Jawaban:**
PDO mendukung prepared statements, sehingga nilai input dipisahkan dari struktur query dan membantu mencegah SQL injection.

## Apa perbedaan PUT dan PATCH?

**Jawaban:**
Dalam aplikasi ini perubahan status menggunakan `PATCH` karena hanya memperbarui satu bagian data, yaitu status kunjungan.

## Ada berapa endpoint?

**Jawaban:**
Aplikasi menyediakan lebih dari sepuluh endpoint, termasuk login, logout, dashboard, pencarian/catatan hewan, kunjungan, pembatalan, perubahan status, dan AI.

## Bagaimana OAuth atau WhatsApp ditangani?

**Jawaban:**
Tidak diterapkan karena aplikasi tahap ini tidak membutuhkannya. WhatsApp ditunda sampai tahap berikutnya, sedangkan pembayaran tetap menggunakan mesin kasir.

## Bagaimana pembatalan divalidasi?

**Jawaban:**
Alasan pembatalan minimal tiga karakter dan maksimal 255 karakter. Kunjungan yang sudah batal tidak dapat dibatalkan kembali.
