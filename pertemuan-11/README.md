# PERTEMUAN 11

Integrasi PHP-MySQL dengan MySQLi dan operasi READ.

1. Persiapan

- Menyalin artefak dari pertemuan 10 sebagai dasar pengerjaan pertemuan 11.
- Membuat database db_pwd_2611500057 di phpMyAdmin, lalu mengimpor tbl_kontak_2611500057.sql (lewati jika tabel sudah ada).

2. Alur Integrasi

Browser meminta index.php, PHP terhubung ke MySQL melalui koneksi.php, menjalankan SELECT, lalu menampilkan hasilnya sebagai tabel HTML.

3. Berkas Koneksi (koneksi.php)

- Host: localhost, port: 3306
- Username: root, password: kosong
- Database: db_pwd_2611500057
- Koneksi menggunakan mysqli_connect() dan dapat digunakan kembali dengan require_once.

4. Operasi READ

- Kueri SELECT dijalankan dengan mysqli_query().
- Hasil diambil sebagai larik asosiatif dengan mysqli_fetch_assoc().
- Data ditampilkan pada bagian Kontak, diurutkan berdasarkan id.

5. Pengamanan Keluaran

Seluruh data dari database ditampilkan melalui fungsi bersihkan() yang memakai htmlspecialchars().

6. Penanganan Kondisi Galat

- Koneksi gagal: tampil pesan kegagalan koneksi.
- Kueri gagal: tampil pesan data gagal diambil.
- Tabel kosong: tampil "Belum ada data kontak."
- Rincian galat dicatat di log server.

7. Skenario Pengujian

Skenario | Cara menguji | Hasil yang diharapkan | Hasil aktual
Normal | Buka index.php | Data tampil dalam tabel | (isi)
Koneksi gagal | Ubah sementara nama database di koneksi.php | Pesan koneksi gagal | (isi)
Kueri gagal | Ubah sementara nama tabel pada kueri | Pesan data gagal diambil | (isi)
Data kosong | Tambahkan WHERE id = 0 sementara sebelum ORDER BY | Belum ada data kontak | (isi)

Kembalikan perubahan sementara setelah pengujian.

8. Catatan

Formulir Kontak belum menyimpan data ke database. Operasi CREATE dikerjakan pada pertemuan 12.

Identitas Mahasiswa:

- Nama: Cantika
- NIM: 2611500057
