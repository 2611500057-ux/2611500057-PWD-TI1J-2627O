# pertemuan 14

CRUD - UPDATE II: Validasi dan Penyimpanan Perubahan Data.

Pertemuan ini melanjutkan baseline pertemuan-13. Operasi DELETE belum dibuat (materi pertemuan-15).

## 1. Perubahan dari pertemuan-13

Hanya `index.php` dan `README.md` yang berubah.

- Formulir edit mengirim kunci utama `id` melalui input `hidden` dengan metode POST.
- Kunci utama diperiksa ulang di sisi peladen (bilangan bulat, minimal 1).
- Validasi dan normalisasi masukan P12 dipakai juga untuk perubahan data.
- Record diperiksa keberadaannya sebelum diubah.
- Perubahan disimpan dengan `UPDATE ... WHERE id = ?` menggunakan MySQLi prepared statement.
- PRG dan flash message berbasis session diterapkan setelah proses UPDATE.
- Jika gagal, masukan sebelumnya ditampilkan kembali pada formulir edit (`old_input_edit`).
- Formulir edit memakai validasi JavaScript yang sama dengan formulir tambah.
- Tombol `Simpan Perubahan` dan tautan `Batal` ditampilkan pada mode edit.

## 2. Alur UPDATE

Formulir edit → POST → validasi ID → validasi dan normalisasi data → cek record → prepared UPDATE → redirect dan flash message → READ.

## 3. Kueri

```sql
SELECT id FROM tbl_kontak_2611500057 WHERE id = ?

UPDATE tbl_kontak_2611500057
SET nama = ?, email = ?, semester = ?, tanggal = ?,
    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
WHERE id = ?
```

Tipe parameter UPDATE: `ssisssssi`.

## 4. Menjalankan aplikasi

1. Salin folder `pertemuan-14` ke direktori web Laragon.
2. Jalankan Apache dan MySQL.
3. Siapkan basis data `db_pwd_2611500057` (lewati jika sudah ada):
   - `sql sebelum p14.sql` membuat basis data dan tabel (tanpa data).
   - `tbl_kontak_2611500057 (1).sql` berisi tabel dan 2 data. Impor ke basis data yang sudah dibuat dan belum memiliki tabel tersebut.
4. Buka `index.php` melalui `localhost`.

Struktur tabel tidak berubah dari pertemuan-13.

## 5. Hasil pengujian

**Lingkungan uji:** pengujian dijalankan oleh Claude (asisten AI) di lingkungan Linux dengan PHP 8.3.6 dan MySQL 8.0.46, memakai data dari `tbl_kontak_2611500057 (1).sql` (ID 1 dan 2). Ini **bukan** hasil pengujian di Laragon pada komputer mahasiswa, sehingga perlu diuji ulang di sana.

### 5.1 Kondisi berhasil

| Skenario | Hasil aktual | Status |
| --- | --- | --- |
| Ubah semua field record ID 1 | `Data berhasil diperbarui.`, nilai baru terbaca di database | Sesuai |
| Simpan tanpa mengubah nilai | `Data berhasil diperbarui.`, data tetap | Sesuai |
| Muat ulang setelah berhasil | Flash message tidak muncul lagi | Sesuai |

### 5.2 Kondisi gagal

Pada seluruh skenario berikut, data di database tidak berubah.

| Skenario | Pesan aktual |
| --- | --- |
| Nama `ab` | Nama harus diisi 3 sampai 50 karakter. |
| Email `abc` | Alamat email tidak valid. |
| Semester `15` | Semester harus berupa angka 1 sampai 14. |
| Tanggal `2026-02-30` | Tanggal kunjungan tidak valid. |
| Jenis pesan di luar pilihan | Jenis pesan tidak valid. |
| Tanpa minat | Pilih minimal satu topik yang diminati. |
| Program studi `XX` | Program studi tidak valid. |
| Pesan hanya spasi | Pesan harus diisi dan maksimal 300 karakter. |
| POST `id` = `abc`, `0`, atau kosong | ID data tidak valid. |
| POST `id` = `122` | Data dengan ID tersebut tidak ditemukan. |
| Eksekusi UPDATE ditolak database (simulasi dengan CHECK constraint sementara) | Perubahan data gagal disimpan ke database. |

Masukan sebelumnya tetap tampil pada formulir edit ketika validasi atau eksekusi UPDATE gagal.

### 5.3 Parameter ID pada URL

| URL | Pesan aktual | Tombol Simpan |
| --- | --- | --- |
| `?id=1` | Data berhasil ditemukan. | Tampil |
| `?id=9x`, `?id=abc`, `?id=0` | ID data tidak valid. | Tidak tampil |
| `?id=122` | Data dengan ID tersebut tidak ditemukan. | Tidak tampil |

### 5.4 Keamanan, peramban, dan regresi

| Skenario | Hasil aktual | Status |
| --- | --- | --- |
| Nama berisi tag HTML dan tanda kutip SQL pada ID 2 | Tersimpan sebagai teks, hanya ID 2 berubah, keluaran di-escape | Sesuai |
| Validasi JavaScript pada mode edit (Chromium) | Nama `ab` ditahan sebelum dikirim | Sesuai |
| Tautan `Batal` | Kembali ke formulir tambah yang kosong | Sesuai |
| Tambah data (CREATE) | `Data berhasil disimpan ke database.` | Sesuai |
| Tambah data gagal | Old input formulir tambah tetap tampil | Sesuai |

## 6. Catatan kendala

Tidak ada kendala pada lingkungan uji di atas.
