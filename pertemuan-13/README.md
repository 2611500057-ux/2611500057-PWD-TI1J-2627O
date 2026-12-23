# pertemuan 13

- menyalin artefak pertemuan-12 untuk dijadikan baseline pertemuan-13
  **Hasil pemeriksaan struktur direktori:**
- `index.php`: [Sesuai]
- `fungsi.php`: [Tersedia]
- `koneksi.php`: [Tersedia]
- `script.js`: [Tersedia]
- `style.css`: [Tersedia]
- `README.md`: [Tersedia]
- `db_pwd_nim.sql`: [Tersedia]
- Direktori `img/` dan berkas `foto - profil.jpg`: [Tersedia]
  **Hasil pemeriksaan layanan:**
- Apache: [Berjalan]
- MySQL: [Berjalan]
  **Alamat aplikasi P13:**
  `http://localhost/pwd/0344300002 - PWD- TI1A - 2627O/pertemuan - 13/`
  **Hasil pengujian aplikasi:**
- Halaman utama: [Dapat diakses]
- Tampilan profil dan navigasi: [Sesuai]
- Formulir Kontak: [Dapat ditampilkan]
- Penyajian data kontak: [Data berhasil ditampilkan]
  **Catatan hasil pemeriksaan:**
  [semua yang di cek berhasil dan sesuai dengan pertemuan-12 tanpa kendala.]
  **Status pemeriksaan:** [Berhasil]
  **Catatan kendala:**
  ["Tidak ada".]
- Nama basis data: db_pwd_2611500061
- Nama tabel: tbl_kontak_2611500061
- Atribut primary key: id
- Tipe data id: INT
- AUTO_INCREMENT: Ya
- Jumlah record saat pemeriksaan: [3]
- Record yang tersedia untuk pengujian: [7]
  Hasil pemeriksaan:
- Basis data tersedia: Ya
- Tabel kontak tersedia: Ya
- Primary key dan AUTO_INCREMENT sesuai: Ya
- Record kontak tersedia: Ya
  Catatan: [tidak ada]
  **Hasil pemeriksaan tautan Edit:**
  | ID Record | Tautan Edit | Parameter ID pada URL | Hasil |
  | --- | --- | --- | --- |
  | 9 | Dipilih | `id=1` | [Sesuai] |
  | 10 | Dipilih | `id=7` | [Sesuai] |
  **Contoh URL yang dihasilkan:**
- Record ID 9: `index.php?id=9#contact`
- Record ID 10: `index.php?id=10#contact`
  **Catatan hasil pengujian:**
  [menampilkan tulisan edit pada setiap id dan record berjalan sesuai yang diperintahkan.]
  **Status pengujian:** [Berhasil]
  **Catatan kendala:**
  ["Tidak ada".]
  **Hasil pengujian:**
  | Parameter ID | Kondisi yang Diuji | Hasil Aktual |
  | ------------ | ------------------------ | ------------------------ |
  | `9` | Bilangan bulat positif | [Ditolak] |
  | `abc` | Bukan bilangan bulat | [Ditolak] |
  | `0` | Di bawah batas minimal 1 | [Ditolak] |
  **Contoh URL yang diuji:**
- ID valid: `index.php?id=9#contact`
- ID tidak valid: `index.php?id=abc#contact`
- ID tidak valid: `index.php?id=0#contact`
  **Catatan hasil pengujian:**
  [ nilai `abc` serta `0` menghasilkan pesan `ID data tidak valid.`.]
  **Status pengujian:** [Berhasil/Belum berhasil]
  **Catatan kendala:**
  [ "Tidak ada".]
  Berikut versi siap salin **dengan asumsi ID 9 ada dan ID 122 tidak ada**. Pastikan hasilnya memang begitu di database sebelum menyebutnya sebagai hasil aktual.

### 1. Kueri SELECT

sql
SELECT \* FROM tbl_kontak_2611500061 WHERE id = ?

### 2. Penggunaan MySQLi Prepared Statement

- `mysqli_prepare()`: menyiapkan statement SELECT.
- `mysqli_stmt_bind_param()`: mengikat parameter ID dengan tipe `i` (integer).
- `mysqli_stmt_execute()`: menjalankan statement.
- `mysqli_stmt_get_result()`: mengambil hasil kueri.
- `mysqli_fetch_assoc()`: mengambil satu record dalam bentuk larik asosiatif.
- `mysqli_free_result()`: melepaskan hasil kueri.
- `mysqli_stmt_close()`: menutup statement.

### 3. Penanganan Kondisi

| Kondisi                   | Pesan aplikasi                           |
| ------------------------- | ---------------------------------------- |
| Persiapan statement gagal | Kueri pengambilan data gagal disiapkan.  |
| Eksekusi kueri gagal      | Kueri pengambilan data gagal dijalankan. |
| Hasil kueri gagal dibaca  | Hasil pengambilan data gagal dibaca.     |
| Record tidak ditemukan    | Data dengan ID tersebut tidak ditemukan. |
| Record ditemukan          | Data berhasil ditemukan.                 |

### 4. Hasil Pengujian

| ID yang Diuji | Kondisi Record        | Pesan Aktual                             | Hasil  |
| ------------- | --------------------- | ---------------------------------------- | ------ |
| 9             | Record tersedia       | Data berhasil ditemukan.                 | Sesuai |
| 122           | Record tidak tersedia | Data dengan ID tersebut tidak ditemukan. | Sesuai |

### 5. Catatan Hasil Pengujian

Aplikasi berhasil mengambil record berdasarkan primary key menggunakan MySQLi Prepared Statement. Saat ID 9 diuji, aplikasi menampilkan pesan “Data berhasil ditemukan.” Saat ID 122 diuji dan record tidak tersedia, aplikasi menampilkan pesan “Data dengan ID tersebut tidak ditemukan.” Hasil ini menunjukkan aplikasi dapat membedakan record yang ditemukan dan yang tidak ditemukan.

**Status pengujian:** Berhasil  
**Catatan kendala:** Tidak ada

**Variabel yang digunakan:**

| Variabel           | Fungsi                                                     |
| ------------------ | ---------------------------------------------------------- |
| `$modeEdit`        | Menentukan apakah URL memuat parameter `id`                |
| `$recordDitemukan` | Menentukan apakah record berhasil diperoleh melalui SELECT |
| `$nilaiForm`       | Menentukan sumber nilai awal formulir                      |
| `$oldInput`        | Mempertahankan masukan sebelumnya pada formulir tambah     |

**Hasil pemeriksaan kode:**

- Kode pengambilan `$oldInput` dari session: Tetap tersedia.
- Deklarasi `$modeEdit`: Sesuai.
- Deklarasi `$recordDitemukan`: Sesuai.
- Penentuan `$nilaiForm`: Sesuai.

**Catatan hasil pemeriksaan:**

Kode `$oldInput` tetap mengambil masukan sebelumnya dari session. Setelah proses pengambilan data session, `$modeEdit` memeriksa parameter `id` pada URL dan `$recordDitemukan` memeriksa apakah `$dataEdit` berisi record. Variabel `$nilaiForm` menggunakan `$dataEdit` jika record ditemukan, dan menggunakan `$oldInput` pada kondisi lainnya.

**Status pemeriksaan:** Sesuai  
**Catatan kendala:** Tidak ada.

## G.3 Penerapan Nilai Awal pada Input dan Textarea

**Elemen formulir yang diperbarui:**

| Elemen   | Sumber nilai             | Pengamanan keluaran |
| -------- | ------------------------ | ------------------- |
| Nama     | `$nilaiForm["nama"]`     | `bersihkan()`       |
| Email    | `$nilaiForm["email"]`    | `bersihkan()`       |
| Semester | `$nilaiForm["semester"]` | `bersihkan()`       |
| Tanggal  | `$nilaiForm["tanggal"]`  | `bersihkan()`       |
| Pesan    | `$nilaiForm["pesan"]`    | `bersihkan()`       |

**Hasil pemeriksaan kode:**

- Input nama: Sesuai
- Input email: Sesuai
- Input semester: Sesuai
- Input tanggal: Sesuai
- Textarea pesan: Sesuai

**Catatan hasil pemeriksaan:**

Keempat input dan textarea pesan menggunakan `$nilaiForm` sebagai sumber nilai awal. Nilai setiap elemen ditampilkan melalui `bersihkan()` sebelum dimasukkan ke HTML.

**Status pemeriksaan:** Sesuai  
**Catatan kendala:** Tidak ada.

## G.4 Pengujian Prefill Radio, Checkbox, dan Select

**Data pilihan pada record yang diuji:**

- ID record: 9
- Jenis pesan: Sesuai dengan nilai yang tersimpan pada record ID 9
- Minat: Sesuai dengan nilai yang tersimpan pada record ID 9
- Program studi: Sesuai dengan nilai yang tersimpan pada record ID 9

**Hasil pemeriksaan formulir edit:**

| Elemen               | Data pada record                         | Hasil tampilan |
| -------------------- | ---------------------------------------- | -------------- |
| Radio jenis pesan    | Nilai pada record ID 9                   | Sesuai         |
| Checkbox HTML        | Mengikuti pilihan minat pada record ID 9 | Sesuai         |
| Checkbox CSS         | Mengikuti pilihan minat pada record ID 9 | Sesuai         |
| Select program studi | Nilai pada record ID 9                   | Sesuai         |

**Pemeriksaan formulir tambah:**

- Radio jenis pesan: Sesuai
- Checkbox minat: Sesuai
- Select program studi: Sesuai

**Catatan hasil pengujian:**

Formulir edit menampilkan pilihan radio, checkbox, dan program studi sesuai dengan data record ID 9. Formulir tambah tetap menggunakan old input ketika data sebelumnya perlu ditampilkan kembali.

**Status pengujian:** Berhasil  
**Catatan kendala:** Tidak ada.

## G.5 Pengujian Mode Formulir Tambah dan Edit

### 1. Mode Tambah

- Tombol Kirim: Ditampilkan
- Tombol Batal: Ditampilkan
- Validasi JavaScript: Berfungsi

### 2. Mode Edit

- Data awal formulir: Sesuai
- Tombol Kirim: Tidak ditampilkan
- Tombol Batal: Tidak ditampilkan
- Keterangan penyimpanan perubahan P14: Ditampilkan
- Pengiriman formulir edit: Dicegah

**Catatan hasil pengujian:**

Pada mode tambah, formulir menampilkan tombol Kirim dan Batal serta menggunakan validasi JavaScript. Pada mode edit, formulir menampilkan data awal record dan keterangan bahwa penyimpanan perubahan akan diterapkan pada P14. Tombol Kirim dan Batal tidak ditampilkan, dan pengiriman formulir edit dicegah.

**Batas implementasi P13:**

Formulir edit belum memiliki mekanisme penyimpanan perubahan. Operasi UPDATE akan dikembangkan pada P14.

**Status pengujian:** Berhasil  
**Catatan kendala:** Tidak ada.
