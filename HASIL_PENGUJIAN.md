# Hasil Pengujian Aktual

Tanggal: 20 Desember 2026

Pengujian dilakukan terhadap aplikasi yang telah disalin ke instalasi XAMPP aktif pada `C:\Users\Hype AMD\Documents\xampp\htdocs\UAS_API_soal`.

## Lingkungan
- Apache: aktif, HTTP 200 pada halaman login.
- MySQL: aktif pada port 3306.
- Database `klinik_hewan`: berhasil di-import.
- PHP: versi 8.2.12.

## Endpoint yang Sudah Diuji

| Endpoint | Hasil |
|---|---|
| `POST /api/auth/login` | Berhasil, session dibuat |
| `GET /api/dashboard` | Berhasil; daftar antrean terurut |
| `GET /api/pets?q=Milo` | Berhasil; 2 data ditemukan |
| `POST /api/pets` | Berhasil; data uji ID 47 dibuat |
| `POST /api/visits` | Berhasil; kunjungan uji ID 47 dibuat |
| `GET /api/visits` | Berhasil; 4 kunjungan awal ditemukan |
| `PATCH /api/visits/47/status` | Berhasil; status diperiksa |
| `POST /api/visits/47/cancel` | Berhasil; kunjungan tetap tersimpan sebagai batal |
| `POST /api/ai/analyze` | Respons gagal terduga karena konfigurasi key/model belum diisi |
| `POST /api/ai/chat` | Berhasil dipanggil; mengembalikan HTTP 502 terduga karena konfigurasi key/model belum diisi |

## Chatbot Dashboard
- Widget AI tersedia pada dashboard sebagai tombol `AI`.
- Widget membuka panel chat, mengirim pesan ke `/api/ai/chat`, dan menampilkan balasan atau pesan kegagalan.
- Belum ada kredensial OmniRoute nyata, sehingga balasan asli belum diuji.
- Nama model `bansos.v1.prodi.mi` telah dipasang pada konfigurasi server XAMPP; API key masih kosong.
- Endpoint `/api/ai/status` telah diverifikasi: `api_key_configured=false`, `model_configured=true`.
- Setelah `.env` runtime disalin ke folder XAMPP aktif, `/api/ai/status` mengembalikan `api_key_configured=true` dan `model_configured=true`.
- Chat OmniRoute berhasil menerima respons nyata untuk pertanyaan keluhan kucing muntah dan tampak lemas.
- Widget chatbot telah terverifikasi terlihat dan terbuka pada halaman Dashboard serta Kunjungan & Antrean.
- Halaman login, dashboard, pasien, kunjungan, dan halaman utama berhasil diuji dengan browser.
- Tambah pasien berhasil dan form tabel dimuat ulang.
- Kunjungan manual berhasil disimpan tanpa ringkasan AI.
- Status kunjungan berhasil diubah menjadi diperiksa.
- Pembatalan berhasil menyimpan status batal dan alasan.
- Login resepsionis dan dokter berhasil.
- Logout mengembalikan pengguna ke halaman login.

## Kredensial Uji
- Pengguna: `admin`
- Kata sandi: `Klinik2026!`

Kata sandi contoh ini hanya untuk pengujian lokal dan perlu diganti bila dipublikasikan.

## Integrasi AI
Belum diuji terhadap OmniRoute nyata karena API key dan nama model dari ruang ujian belum disediakan. Aplikasi telah menangani kondisi konfigurasi kosong dan mengembalikan JSON kegagalan tanpa menghentikan alur manual.
