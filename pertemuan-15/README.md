# pertemuan 15

CRUD - DELETE melalui POST dan Persiapan UAS.

Pertemuan ini melanjutkan baseline pertemuan-14. Dengan penambahan DELETE, operasi Create, Read, Update, dan Delete sudah terintegrasi.

## 1. Perubahan dari pertemuan-14

Hanya `index.php`, `script.js`, dan `README.md` yang berubah.

- Setiap record pada daftar memiliki formulir dan tombol `Hapus`.
- Formulir hapus mengirim kunci utama melalui input `hidden` `hapus_id` dengan metode POST.
- Konfirmasi JavaScript `confirm()` ditampilkan sebelum formulir hapus dikirim.
- Metode permintaan dan kunci utama diperiksa di sisi peladen (bilangan bulat, minimal 1).
- Record diperiksa keberadaannya sebelum dihapus.
- Data dihapus dengan `DELETE ... WHERE id = ?` menggunakan MySQLi prepared statement.
- PRG dan flash message berbasis session diterapkan setelah proses DELETE.

## 2. Alur DELETE

READ → tombol Hapus → konfirmasi → POST → validasi ID → cek record → prepared DELETE → redirect dan flash message → READ.

## 3. Kueri

```sql
SELECT id FROM tbl_kontak_2611500057 WHERE id = ?

DELETE FROM tbl_kontak_2611500057 WHERE id = ?
```

Tipe parameter DELETE: `i`.

## 4. Menjalankan aplikasi

1. Salin folder `pertemuan-15` ke direktori web Laragon.
2. Jalankan Apache dan MySQL.
3. Siapkan basis data `db_pwd_2611500057` (lewati jika sudah ada):
   - `sql sebelum p14.sql` membuat basis data dan tabel (tanpa data).
   - `tbl_kontak_2611500057 (1).sql` berisi tabel dan 2 data. Impor ke basis data yang sudah dibuat dan belum memiliki tabel tersebut.
4. Buka `index.php` melalui `localhost`.

Struktur tabel tidak berubah dari pertemuan-14.

## 5. Hasil pengujian

**Lingkungan uji:** pengujian dijalankan oleh Claude (asisten AI) di lingkungan Linux dengan PHP 8.3.6 (server bawaan PHP), MySQL 8.0.46, dan Chromium, memakai data dari `tbl_kontak_2611500057 (1).sql`. Ini **bukan** hasil pengujian di Laragon pada komputer mahasiswa, sehingga perlu diuji ulang di sana.

### 5.1 Siklus CRUD

| Skenario | Hasil aktual | Status |
| --- | --- | --- |
| CREATE data baru (ID 3) | `Data berhasil disimpan ke database.` | Sesuai |
| READ setelah CREATE | ID 1, 2, dan 3 tampil | Sesuai |
| UPDATE nama ID 3 | `Data berhasil diperbarui.` | Sesuai |
| Tekan Hapus lalu Cancel | Data tidak berubah | Sesuai |
| Tekan Hapus lalu OK | `Data berhasil dihapus.`, ID 3 hilang | Sesuai |
| Muat ulang setelah berhasil | Flash message tidak muncul lagi | Sesuai |
| Hapus record lain saat mode edit | Record terhapus, kembali ke formulir tambah | Sesuai |
| Hapus record terakhir | `Belum ada data kontak yang tersimpan.` | Sesuai |

### 5.2 Kondisi gagal

Pada seluruh skenario berikut, data di database tidak berubah.

| Skenario | Pesan aktual |
| --- | --- |
| POST `hapus_id` = `abc`, `0`, `-1`, kosong, atau `1 OR 1=1` | ID data tidak valid. |
| POST `hapus_id` berupa larik | ID data tidak valid. |
| POST `hapus_id` = `122` | Data dengan ID tersebut tidak ditemukan. |
| Hapus ulang ID yang sudah terhapus | Data dengan ID tersebut tidak ditemukan. |
| DELETE ditolak database (simulasi dengan foreign key sementara) | Data gagal dihapus dari database. |

Membuka `index.php?hapus_id=1` (metode GET) tidak menghapus data.

## 6. Catatan kendala

Tidak ada kendala pada lingkungan uji di atas. Konfirmasi hapus bergantung pada JavaScript; jika JavaScript dinonaktifkan, data langsung dihapus saat tombol `Hapus` ditekan.
