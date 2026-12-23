# Pertemuan 12

## Kegiatan yang Dilakukan

- Menyalin hasil pekerjaan dari pertemuan 11 (P11) untuk dijadikan dasar pengerjaan pertemuan 12 (P12).
- Memeriksa kembali tampilan website melalui localhost dan memastikan semua berkas sudah lengkap.
- Memeriksa database dan memastikan tabel kontak P12 sudah siap digunakan.
- Memahami bahwa menggabungkan input pengguna secara langsung ke dalam perintah SQL dapat berisiko karena karakter tertentu bisa mengubah susunan perintah SQL.
- Menggunakan parameter agar data yang dimasukkan pengguna dipisahkan dari perintah SQL.
- Memastikan jumlah, urutan, dan tipe parameter sesuai dengan kolom serta placeholder pada kueri.
- Menambahkan `require_once("fungsi.php");` dan memastikan program masih berjalan dengan baik.
- Memastikan `require_once("koneksi.php");` tetap digunakan.

## Hasil Pemeriksaan Formulir

- Saat halaman dibuka, metode yang digunakan adalah GET.
- Saat formulir dikirim, metode yang digunakan adalah POST.
- Tidak ditemukan kesalahan PHP.
- Kode untuk mengambil dan menyesuaikan data formulir sudah ditambahkan ke `index.php`.
- Pengujian spasi akan dilakukan pada tahap pengujian berikutnya.
- Halaman P12 berhasil dibuka melalui browser tanpa menampilkan kesalahan PHP.
- Pengujian setiap aturan validasi belum dilakukan pada tahap pemeriksaan awal.

## Validasi Data Formulir

- Program mengambil pilihan minat dalam bentuk array.
- Pilihan yang diterima hanya HTML atau CSS.
- Pengguna harus memilih minimal satu pilihan.
- Pilihan yang sudah dipilih digabung menggunakan `implode()`.
- Jika data yang dimasukkan tidak sesuai aturan, program akan menolaknya.
- Pesan kesalahan ditampilkan sesuai dengan kesalahan yang terjadi.
- Data yang sudah diisi tetap muncul kembali ketika validasi gagal.

## Penyimpanan Data ke Database

- Data formulir yang valid berhasil disimpan ke tabel `tbl_kontak_2611500057`.
- Data yang berhasil disimpan dapat dilihat melalui phpMyAdmin.
- Atribut formulir `data-validation` sudah dikembalikan menjadi `contact`.
- Kueri INSERT digunakan untuk memasukkan delapan nilai formulir ke dalam tabel.
- Kueri menggunakan delapan placeholder (`?`).
- Kolom `id` tidak dimasukkan karena sudah menggunakan `AUTO_INCREMENT`.

## Pemeriksaan Kueri dan Parameter

- Nama tabel, delapan kolom, dan delapan placeholder sudah diperiksa.
- Statement disiapkan menggunakan `mysqli_prepare()` dengan koneksi `$koneksi` dan kueri `$sqlInsert`.
- Hasil persiapan statement diperiksa menggunakan `if ($stmt)`.
- Jika persiapan gagal, pesan kesalahan dan data formulir disimpan ke session.
- Parameter dihubungkan menggunakan `mysqli_stmt_bind_param()`.
- Terdapat delapan variabel yang sesuai dengan delapan placeholder.
- Semester menggunakan tipe integer (`i`), sedangkan tujuh data lainnya menggunakan tipe string (`s`).
- Jumlah, urutan, dan tipe parameter sudah diperiksa dan sesuai.
- Hasil `mysqli_stmt_execute()` diperiksa menggunakan percabangan `if`.
- Jika berhasil, pesan keberhasilan disimpan ke session.
- Jika gagal, pesan kesalahan dan data formulir sebelumnya disimpan ke session.
- Fungsi `mysqli_stmt_close($stmt)` diletakkan setelah pemeriksaan hasil eksekusi dan masih berada di dalam blok `if ($stmt)`.
- Urutan penutupan statement sudah diperiksa dan benar.

## Hasil Pengujian Penyimpanan

- Terdapat lima data yang terlihat pada tabel `tbl_kontak_2611500057`.
- Data nomor 4 dan 5 memiliki isi yang sama karena formulir valid dikirim sebanyak dua kali.
- Data yang tersimpan sudah sesuai dengan informasi yang dikirim melalui formulir.
- Kode untuk menangani kegagalan `mysqli_stmt_execute()` sudah diperiksa.
- Pengujian kegagalan INSERT tidak dilakukan dengan mengubah tabel atau database.

## Hasil Pengujian Akhir

- Ketika formulir diisi dengan benar, muncul pesan berhasil dan data tersimpan ke database.
- Saat halaman dimuat ulang, formulir tidak mengirim ulang data POST dan tidak menambahkan data baru.
- Ketika formulir diisi dengan data yang tidak sesuai, pesan kesalahan akan ditampilkan.
- Data yang sudah diisi tetap muncul kembali setelah validasi gagal.
- Atribut `data-validation` sudah dikembalikan menjadi `contact`.

## Pemeriksaan Database dan Berkas

- Nama tabel database: `tbl_kontak_2611500057`.
- Jumlah data saat proses ekspor: 5 record.
- Nama berkas ekspor terbaru: `db_pwd_2611500057.sql`.
- Berkas ekspor sudah mencakup struktur tabel dan data di dalamnya.
- Kode program, `README.md`, dan berkas SQL sudah diperiksa kembali.

## Kesimpulan

Pada pertemuan 12 ini, saya melanjutkan pekerjaan dari pertemuan sebelumnya dengan memeriksa tampilan website, formulir, validasi data, dan penyimpanan ke database. Saya juga mempelajari penggunaan prepared statement agar proses penyimpanan data lebih aman. Dari kegiatan ini, saya menjadi lebih memahami cara mengolah data formulir, memeriksa kesalahan, dan memastikan data berhasil tersimpan ke database dengan benar.
