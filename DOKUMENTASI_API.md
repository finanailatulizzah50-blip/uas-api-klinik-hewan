# Dokumentasi API

Base URL lokal:

`http://localhost/UAS_API_soal/api/index.php/`

Semua endpoint JSON. Endpoint selain login memerlukan session login dari browser atau Postman.

## 1. Login
- Metode: `POST`
- URL: `/auth/login`
- Fungsi: Memvalidasi pengguna dan membuat session.
- Validasi: username pola alfanumerik `3-50`, password `8-255`.
- Request:
```json
{"username":"admin","password":"Klinik2026!"}
```
- Response 200:
```json
{"success":true,"message":"Login berhasil.","user":{"id":1,"username":"admin","full_name":"Carol Petugas","role":"resepsionis"}}
```

## 2. Logout
- Metode: `POST`
- URL: `/auth/logout`
- Fungsi: Menghapus session.
- Request: tanpa body.
- Response 200:
```json
{"success":true,"message":"Logout berhasil."}
```

## 3. Dashboard
- Metode: `GET`
- URL: `/dashboard`
- Fungsi: Ringkasan kunjungan hari ini dan antrean aktif.
- Response 200:
```json
{"success":true,"data":{"today_visits":4,"active_visits":3,"emergency_waiting":1,"queue":[]}}
```

## 4. Daftar/Cari Hewan
- Metode: `GET`
- URL: `/pets?q=Milo`
- Validasi: panjang query dibatasi oleh query SQL dan maksimal 100 hasil.
- Response 200:
```json
{"success":true,"data":[{"id":1,"name":"Milo","species":"Kucing","age_years":"3.0","owner_name":"Budi Santoso","phone":"081234567890"}]}
```

## 5. Tambah Hewan dan Pemilik
- Metode: `POST`
- URL: `/pets`
- Fungsi: Membuat atau memperbarui pemilik berdasarkan nomor HP, lalu membuat data hewan.
- Request:
```json
{"owner_name":"Budi Santoso","phone":"081234567890","pet_name":"Milo","species":"Kucing","age_years":3}
```
- Validasi: pemilik 2-100 karakter, HP 8-20 karakter, hewan 1-100 karakter, jenis 2-50 karakter.
- Response 201:
```json
{"success":true,"message":"Data hewan berhasil disimpan.","data":{"id":5}}
```

## 6. Detail Hewan
- Metode: `GET`
- URL: `/pets/{id}`
- Contoh: `/pets/1`
- Response 404 bila tidak ditemukan.

## 7. Daftar/Cari Kunjungan
- Metode: `GET`
- URL: `/visits?status=menunggu&q=Milo`
- Fungsi: Menampilkan kunjungan; status yang valid adalah menunggu/diperiksa/selesai/batal.
- Urutan daftar aktif: darurat, sedang, rendah, lalu urutan kedatangan.
- Response 200:
```json
{"success":true,"data":[{"id":1,"pet_name":"Milo","owner_name":"Budi Santoso","complaint":"Muntah sejak pagi","urgency":"darurat","status":"menunggu"}]}
```

## 8. Daftarkan Kunjungan
- Metode: `POST`
- URL: `/visits`
- Fungsi: Menyimpan kunjungan dengan hasil pengguna yang telah ditinjau.
- Request:
```json
{"pet_id":1,"complaint":"Muntah sejak pagi dan tampak lemas","urgency":"darurat","ai_summary":"Hewan muntah dan tampak lemas sejak pagi.","ai_suggested_urgency":"darurat","ai_reviewed":true}
```
- Validasi: keluhan 3-5000, urgensi valid, `ai_reviewed=true`, pet_id ada.
- Response 201:
```json
{"success":true,"message":"Kunjungan berhasil didaftarkan.","data":{"id":5}}
```

## 9. Ubah Status Kunjungan
- Metode: `PATCH`
- URL: `/visits/{id}/status`
- Request:
```json
{"status":"diperiksa"}
```
- Status valid: menunggu, diperiksa, selesai. Kunjungan batal tidak dapat diubah.
- Response 200:
```json
{"success":true,"message":"Status kunjungan diperbarui."}
```

## 10. Batalkan Kunjungan
- Metode: `POST`
- URL: `/visits/{id}/cancel`
- Fungsi: Menandai batal dan tetap menyimpan riwayat.
- Request:
```json
{"reason":"Pemilik sudah datang tetapi salah memilih jadwal kunjungan."}
```
- Response 200:
```json
{"success":true,"message":"Kunjungan ditandai batal dan tetap tersimpan."}
```

## 11. Analisis OmniRoute
- Metode: `POST`
- URL: `/ai/analyze`
- Fungsi: AI merangkum keluhan dan mengusulkan urgensi. Hasil tidak otomatis disimpan.
- Request:
```json
{"complaint":"Mochi dari kemarin lemas, tadi pagi muntah."}
```
- Response 200:
```json
{"success":true,"message":"Hasil AI perlu ditinjau pengguna sebelum disimpan.","data":{"summary":"Hewan lemas sejak kemarin dan muntah pagi ini.","suggested_urgency":"sedang","review_required":true}}
```
- Jika konfigurasi/key/model kosong, timeout, HTTP error, atau respons tidak valid: HTTP 502 dengan pesan kegagalan. Pengguna dapat memakai alur manual.

## 12. Chatbot Dashboard
- Metode: `POST`
- URL: `/ai/chat`
- Fungsi: Mengirim pertanyaan petugas ke OmniRoute melalui backend. Digunakan pada widget chatbot dashboard.
- Request:
```json
{"message":"Ringkas keluhan kucing muntah sejak pagi dan tampak lemas."}
```
- Validasi: pesan 3-2000 karakter.
- Response 200:
```json
{"success":true,"data":{"answer":"Keluhan menunjukkan muntah dan kelemahan sejak pagi. Hasil ini bukan diagnosis dan perlu ditinjau dokter."}}
```
- Jika AI gagal: HTTP 502 dengan pesan timeout, konfigurasi, HTTP error, atau format respons tidak valid. Widget menampilkan pesan kegagalan tanpa menghentikan aplikasi.

## Kesalahan Umum
- `401`: belum login.
- `403`: peran tidak berhak.
- `404`: resource tidak ditemukan.
- `422`: validasi input gagal.
- `502`: kegagalan integrasi AI.
- `500`: kesalahan basis data/server.
