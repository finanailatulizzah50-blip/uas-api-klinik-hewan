# Panduan Pengujian dengan Postman

## Persiapan
1. Aktifkan Apache dan MySQL.
2. Import `database.sql`.
3. Login melalui browser atau Postman.
4. Buat Environment variable `base_url=http://localhost/UAS_API_soal/api/index.php`.

Postman harus menyimpan cookie session. Aktifkan Interceptor/Cookie Jar atau uji login dan endpoint berikut dalam satu collection.

## Urutan Pengujian
1. `POST {{base_url}}/auth/login`
2. `GET {{base_url}}/dashboard`
3. `GET {{base_url}}/pets?q=Milo`
4. `POST {{base_url}}/pets`
5. `POST {{base_url}}/ai/analyze`
6. `POST {{base_url}}/visits`
7. `GET {{base_url}}/visits`
8. `PATCH {{base_url}}/visits/1/status` dengan body status diperiksa
9. `POST {{base_url}}/visits/1/cancel` dengan alasan
10. `POST {{base_url}}/auth/logout`

## Header
Untuk semua request berbody:
`Content-Type: application/json`

## Contoh Login
```json
{"username":"admin","password":"Klinik2026!"}
```

## Contoh Data Hewan
```json
{"owner_name":"Test Pemilik","phone":"081200001111","pet_name":"Test Milo","species":"Kucing","age_years":2.5}
```

## Contoh Kunjungan
```json
{"pet_id":1,"complaint":"Muntah sejak pagi dan tampak lemas","urgency":"darurat","ai_summary":"Hewan muntah dan tampak lemas.","ai_suggested_urgency":"darurat","ai_reviewed":true}
```

## Pengujian Pengabaian
- Login salah: status 401.
- Pet tanpa nama: status 422.
- Hewan tidak ada: status 404.
- AI tanpa konfigurasi: status 502.
- Pembatalan kedua kali: status 404.
