# PERTEMUAN 10

1. Persiapan

- Menyalin artefak dari pertemuan 09 sebagai dasar pengerjaan pertemuan 10.
- Memeriksa kesiapan phpMyAdmin dan repositori pertemuan 10.

2. Identifikasi Formulir Kontak

Formulir Kontak pada index.php memiliki delapan data input, yaitu:

1. nama – Text
2. email – Email
3. semester – Number
4. tanggal – Date
5. jenis_pesan – Radio
6. minat[] – Checkbox (HTML dan CSS)
7. prodi – Select
8. pesan – Textarea

Data profil mahasiswa seperti NIM, nama, dan program studi tidak termasuk data formulir Kontak.

3. Perancangan Database

Database dan tabel yang digunakan:

- Nama Database: db_pwd_2611500057
- Nama Tabel: tbl_kontak_2611500057

Pilihan checkbox minat[] disimpan dalam satu kolom dengan pemisah koma, contohnya HTML, CSS.

4. Struktur Tabel

No. | Atribut | Tipe Data | Ketentuan
1 | id | INT | PRIMARY KEY, AUTO_INCREMENT
2 | nama | VARCHAR(50) | -
3 | email | VARCHAR(255) | -
4 | semester | TINYINT | -
5 | tanggal | DATE | -
6 | jenis_pesan | VARCHAR(20) | -
7 | minat | VARCHAR(50) | -
8 | prodi | VARCHAR(2) | -
9 | pesan | VARCHAR(300) | -

5. Pembuatan Database dan Tabel

Pembuatan database menggunakan perintah CREATE DATABASE, sedangkan USE digunakan untuk memilih database. Selanjutnya, CREATE TABLE digunakan untuk membuat tabel beserta sembilan atribut sesuai rancangan.

Struktur database dan tabel diperiksa kembali melalui phpMyAdmin.

6. Pengisian Data

Data awal dimasukkan menggunakan fasilitas Insert pada phpMyAdmin. Kolom id tidak perlu diisi karena menggunakan AUTO_INCREMENT.

Data yang dimasukkan:

- Nama: Andi
- Email: andi@example.com
- Semester: 2
- Tanggal: 2026-11-19
- Jenis pesan: pertanyaan
- Minat: HTML dan CSS
- Prodi: TI
- Pesan: Saya ingin belajar pemrograman web.

7. Pemeriksaan Data

Data diperiksa melalui tab Browse untuk memastikan seluruh nilai tersimpan sesuai rancangan. Kolom jenis pesan menggunakan nama jenis_pesan dan data awal memiliki ID 1.

8. Ekspor Database

Pengaturan ekspor yang digunakan:

- Database: db_pwd_2611500057
- Export Method: Quick
- Format: SQL

Berkas hasil ekspor bernama db_pwd_2611500057.sql.

9. Pemeriksaan File SQL

File hasil ekspor diperiksa untuk memastikan perintah CREATE TABLE memuat sembilan kolom dan INSERT INTO berisi data awal yang sesuai dengan isi tabel pada phpMyAdmin.

10. Kesimpulan

Pengerjaan pertemuan 10 mencakup pembuatan database, perancangan tabel, pengisian data, pemeriksaan data, serta ekspor database ke format SQL.

Identitas Mahasiswa:

- Nama: Cantika
- NIM: 2611500057

Hasil Akhir:

- Database: db_pwd_2611500057
- Tabel: tbl_kontak_2611500057
- Jumlah kolom: 9
- Primary Key: id
- Auto Increment: Aktif
- File ekspor: db_pwd_2611500057.sql