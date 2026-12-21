# Analisis Kebutuhan - Aplikasi Klinik Hewan

## Identitas
- Nama: Fina Nailatul Izzah
- NIM: 25781060
- Studi kasus: 1 - Klinik Hewan
- Sumber kebutuhan: transkrip percakapan Peter, Carol, Dokter, dan Steve

## Ringkasan Keputusan Akhir
Aplikasi digunakan oleh petugas klinik untuk mencatat hewan dan pemilik, mendaftarkan kunjungan, mengelola antrean, membatalkan kunjungan yang salah, serta melihat riwayat kunjungan. Pemilik hewan tidak memiliki akun. Semua petugas harus login. Urgensi dapat dibantu AI, tetapi petugas atau dokter wajib meninjau dan dapat mengubah hasil AI. AI tidak boleh memberi diagnosis atau menyebut obat. Pembayaran, WhatsApp otomatis, dan akun pemilik bukan bagian aplikasi ini.

## Aktor
| Aktor | Kewenangan |
|---|---|
| Resepsionis/petugas | Login, mencari pasien, mencatat pemilik dan hewan, mendaftarkan kunjungan, membatalkan kunjungan |
| Dokter | Login, melihat riwayat, meninjau/mengubah urgensi, mengubah status kunjungan menjadi diperiksa atau selesai |
| Sistem AI OmniRoute | Merangkum keluhan dan mengusulkan urgensi rendah/sedang/darurat |

Hak akses tambahan dipisahkan dalam dua peran:
- `resepsionis`: dapat mengelola data pemilik, hewan, kunjungan, antrean, dan pembatalan.
- `dokter`: dapat melakukan seluruh fungsi resepsionis serta mengubah status pemeriksaan.

## Kebutuhan Fungsional
**Pasti disebut dalam percakapan:**
1. Sistem menyediakan login pengguna dengan nama pengguna dan kata sandi.
2. Sistem menyimpan nama hewan, jenis hewan, umur, nama pemilik, dan nomor HP pemilik.
3. Sistem mencari hewan berdasarkan nama hewan atau nomor HP pemilik.
4. Sistem menampilkan riwayat kunjungan berdasarkan tanggal, keluhan, dan status penyelesaian.
5. Sistem mencatat keluhan pemilik saat kunjungan didaftarkan.
6. Sistem menampilkan antrean dengan urutan berikut:
   - kunjungan darurat paling atas;
   - kunjungan selain darurat mengikuti urutan kedatangan;
   - kunjungan sedang tidak boleh melompati kunjungan ringan secara otomatis.
7. Status kunjungan adalah menunggu, diperiksa, selesai, atau batal.
8. Dokter/petugas dapat mengubah status kunjungan.
9. Kunjungan selesai atau batal tidak ditampilkan pada antrean aktif.
10. Kunjungan tidak dapat dihapus permanen; kunjungan dapat ditandai batal beserta alasan pembatalan dan tetap tersimpan.
11. AI merangkum keluhan menjadi satu-dua kalimat dan mengusulkan urgensi rendah/sedang/darurat.
12. Pengguna harus meninjau dan dapat mengubah hasil AI sebelum hasil disimpan pada kunjungan.
13. AI dilarang memberi diagnosis dan menyebut obat.
14. Jika AI gagal atau lambat, aplikasi tetap dapat menyimpan kunjungan dengan input urgensi manual.
15. Sistem menampilkan dashboard jumlah kunjungan aktif, antrean darurat, dan kunjungan hari ini.

**Usulan tambahan dari pengembang - bukan permintaan eksplisit:**
- Validasi format nama pengguna, nama, nomor HP, umur, dan panjang keluhan.
- Notifikasi berhasil/gagal di antarmuka.
- Filter daftar kunjungan berdasarkan status.
- Audit sederhana untuk pencatatan pembatalan.

Usulan tambahan tersebut tidak mengubah keputusan akhir percakapan.

## Kebutuhan Nonfungsional
1. Dibangun dengan PHP Native, MySQL, HTML, CSS, JavaScript, dan Bootstrap.
2. Dijalankan pada XAMPP Apache/MySQL.
3. API menggunakan JSON dan PDO prepared statements.
4. Session PHP dan password hashing digunakan untuk autentikasi.
5. API key dan nama model OmniRoute disimpan di `.env` atau konfigurasi lokal server, tidak disertakan pada JavaScript.
6. Koneksi AI memiliki timeout, penanganan HTTP error, dan validasi respons AI.
7. Data sensitif tidak ditampilkan dalam URL atau source code browser.
8. Responsif untuk desktop dan layar relatif kecil.
9. Error ditangani tanpa menampilkan detail internal kepada pengguna.

## Batasan Sistem
- Tidak menangani pembayaran atau koneksi QR/struk.
- Tidak mengirim WhatsApp otomatis.
- Pemilik hewan tidak memiliki akun aplikasi.
- Tidak menyediakan diagnosis atau rekomendasi obat dari AI.
- AI tidak dapat menentukan urgensi secara final; hanya mengusulkan.
- Kunjungan tidak dapat dihapus permanen.
- Integrasi AI membutuhkan API key dan model yang diberikan di ruang ujian.

## Usulan yang Ditolak
| Usulan | Keputusan |
|---|---|
| Pemilik hewan login | Ditolak |
| Pembayaran QR dan laporan keuangan | Ditolak; pembayarannya tetap di mesin kasir |
| Pengiriman WhatsApp | Ditunda untuk tahap berikutnya |
| AI memberi diagnosis/resep | Ditolak |
| Penghapusan kunjungan | Ditolak; diganti status batal |
