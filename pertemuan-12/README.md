# pertemuan-12

- menyalin artefak p11 untuk dijadikan baseline p12
- memeriksa kembali tampilan localhost dan kelengkapan berkas
- memeriksa basis data dan kesiapan tabel kontak p12
- Contoh kueri yang berisiko adalah menggabungkan nilai masukan langsung
  ke dalam teks SQL, seperti contoh $sql pada modul. Jika masukan berisi
  karakter khusus SQL, susunan kueri dapat terpengaruh.
- Nilai masukan diikat ke parameter secara terpisah dari struktur
  perintah SQL sebelum kueri dijalankan.
- Jumlah, urutan, dan tipe parameter harus sesuai dengan kolom dan
  placeholder pada kueri.
- menambahkan require_once("fungsi.php"); dan memeriksa apakah masih berfungsi
  require_once("koneksi.php");
- Hasil pengujian:
- Halaman dibuka: Request Method GET.
- Formulir dikirim: Request Method POST.
- Tidak muncul galat PHP.
- Kode pengambilan dan normalisasi sudah ditambahkan ke index.php.
- Pengujian spasi akan diperiksa pada tahap pengujian berikutnya.
- Hasil pemeriksaan:
- Halaman P12 dibuka di browser tanpa galat PHP.
- Pengujian setiap aturan validasi: belum dilakukan.
- PHP mengambil minat sebagai larik, hanya menerima pilihan HTML atau CSS,
  memastikan minimal satu pilihan, lalu menggabungkan pilihan dengan implode().
  - Masukan tidak valid ditolak oleh validasi PHP.
- Pesan kesalahan tampil sesuai aturan yang dilanggar.
- Nilai formulir tetap terisi kembali setelah validasi gagal.
- Masukan valid berhasil disimpan ke tabel `tbl_kontak_2611500061`.
- Record baru terlihat di phpMyAdmin.
- Atribut formulir `data-validation` sudah dikembalikan ke `contact`.
- Kueri INSERT menambahkan delapan nilai formulir ke tabel
  tbl_kontak_2611500061. Kueri menggunakan delapan placeholder (?).
  Kolom id tidak dicantumkan karena menggunakan AUTO_INCREMENT.
- Hasil pemeriksaan:
  Nama tabel, delapan kolom, dan delapan placeholder sudah diperiksa.
- Statement disiapkan menggunakan mysqli_prepare() dengan koneksi
  $koneksi dan kueri $sqlInsert. Hasilnya diperiksa menggunakan if ($stmt).
  Jika persiapan gagal, pesan kesalahan dan nilai formulir disimpan
  ke session.
- Hasil pemeriksaan: kode dan penanganan kegagalan sudah diperiksa.
- Parameter diikat menggunakan mysqli_stmt_bind_param().
  Terdapat delapan variabel sesuai delapan placeholder.
  Semester menggunakan tipe integer (i), sedangkan tujuh nilai
  lainnya menggunakan tipe string (s).
- Hasil pemeriksaan: jumlah, urutan, dan tipe parameter sudah diperiksa.
- Hasil mysqli_stmt_execute() diperiksa dengan percabangan if.
  Kondisi berhasil menyimpan pesan keberhasilan ke session.
  Kondisi gagal menyimpan pesan kesalahan dan old input.
- Hasil pemeriksaan: penanganan kondisi berhasil dan gagal sudah diperiksa
- mysqli_stmt_close($stmt) berada setelah pemeriksaan hasil
mysqli_stmt_execute() dan masih di dalam blok if ($stmt).
- Hasil pemeriksaan: urutan penutupan statement sudah benar.
- Lima record terlihat pada tabel tbl_kontak_2611500061.
- Record nomor 4 dan 5 berisi data pengujian yang sama karena formulir
  valid dikirim dua kali.
- Nilai pada record sesuai dengan data yang dikirim melalui formulir.
- Kode penanganan jika mysqli_stmt_execute() gagal sudah diperiksa.
- Kegagalan INSERT tidak dipaksakan dengan mengubah tabel atau database.
- Formulir valid menampilkan pesan berhasil dan data tersimpan.
- Muat ulang halaman tidak mengirim ulang POST atau menambah record.
- Formulir tidak valid menampilkan pesan kesalahan.
- Nilai yang sudah diisi tetap tampil kembali setelah validasi gagal.
- Atribut data-validation sudah dikembalikan menjadi contact.
- - Database:
- Tabel: tbl_kontak_2611500061
- Jumlah record saat ekspor: 5
- Berkas ekspor terbaru: db_pwd_2611500061.sql
- Ekspor mencakup struktur tabel dan data.
- Kode, README.md, dan berkas SQL sudah diperiksa
