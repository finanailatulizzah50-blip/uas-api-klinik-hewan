# Panduan Demonstrasi dan Pertanyaan Dosen

## Urutan Demonstrasi
1. Tunjukkan database dan tabel di phpMyAdmin.
2. Login menggunakan akun petugas.
3. Cari hewan lama berdasarkan nama atau nomor HP.
4. Tambah pasien baru.
5. Masukkan keluhan dan panggil OmniRoute.
6. Tinjau ubah ringkasan/urgensi jika perlu, lalu centang peninjauan pengguna.
7. Simpan kunjungan dan tunjukkan antrean darurat paling atas.
8. Ubah status kunjungan menjadi diperiksa dan selesai.
9. Tandai kunjungan batal beserta alasan; tunjukkan data tetap ada di riwayat.
10. Tunjukkan bahwa AI gagal/manual masih bisa menyimpan kunjungan.
11. Tunjukkan beberapa endpoint melalui Postman.

## Pertanyaan yang Mungkin Diberikan
1. Mengapa AI tidak boleh menentukan urgensi final?
2. Apa yang terjadi jika AI gagal atau timeout?
3. Mengapa kunjungan tidak dihapus permanen?
4. Bagaimana prioritas antrean diterapkan?
5. Apa perbedaan peran petugas dan dokter?
6. Mengapa tidak ada akun pemilik?
7. Di mana API key disimpan?
8. Mengapa prepared statements digunakan?
9. Bagaimana data divalidasi?
10. Bagaimana cara kerja session dan logout?
11. Endpoint apa saja yang tersedia?
12. Apa batasan AI dalam kasus ini?

## Jawaban Singkat
- Urgensi final ditinjau pengguna; AI hanya mengusulkan.
- AI gagal tidak menghentikan pendaftaran; form manual tetap tersedia.
- Pembatalan bukan penghapusan agar riwayat tidak hilang.
- Darurat lebih tinggi, lalu urutan kedatangan.
- Petugas mengelola data dan kunjungan; dokter dapat mengelola pemeriksaan.
- Pemilik tidak memakai aplikasi berdasarkan percakapan.
- API key hanya ada di `.env/config server`.
- PDO prepared statements mengurangi risiko SQL injection.
- Validasi dilakukan backend dan frontend.
- Session PHP dibatasi dengan role/authorization.
