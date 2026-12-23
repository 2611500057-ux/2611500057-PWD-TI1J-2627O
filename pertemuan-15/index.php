<?php
session_start();

require_once("fungsi.php");
require_once("koneksi.php");

// Mengambil semua record untuk ditampilkan.
$sql = "SELECT * FROM tbl_kontak_2611500057";
$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Kueri SELECT gagal dijalankan.");
}

$dataKontak = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $dataKontak[] = $baris;
}

mysqli_free_result($hasil);

// P13: Mengambil dan memvalidasi ID dari URL, lalu mencari record.
$pesanEdit = "";
$dataEdit = null;

if (isset($_GET["id"])) {
    $idInput = is_string($_GET["id"])
        ? trim($_GET["id"])
        : "";

    $idValid = filter_var(
        $idInput,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        $sqlEdit = "SELECT * FROM tbl_kontak_2611500057 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);

                if ($hasilEdit === false) {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                } else {
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);

                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";
                    }

                    mysqli_free_result($hasilEdit);
                }
            }

            mysqli_stmt_close($stmtEdit);
        }
    }
}

// P12: Mengambil dan memvalidasi data formulir.
// P14: Proses yang sama dipakai untuk menyimpan perubahan data.
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // P15: Kunci hapus_id hanya dikirim oleh formulir hapus.
    if (isset($_POST["hapus_id"])) {
        $idHapusPost = is_string($_POST["hapus_id"])
            ? trim($_POST["hapus_id"])
            : "";

        $idHapus = filter_var(
            $idHapusPost,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        $pesanGagal = "";

        if ($idHapus === false) {
            $pesanGagal = "ID data tidak valid.";
        } else {
            // P15: Memastikan record ada sebelum dihapus.
            $sqlCek = "SELECT id FROM tbl_kontak_2611500057 WHERE id = ?";
            $stmtCek = mysqli_prepare($koneksi, $sqlCek);

            if (!$stmtCek) {
                $pesanGagal = "Kueri pemeriksaan data gagal disiapkan.";
            } else {
                mysqli_stmt_bind_param($stmtCek, "i", $idHapus);

                if (!mysqli_stmt_execute($stmtCek)) {
                    $pesanGagal = "Kueri pemeriksaan data gagal dijalankan.";
                } else {
                    mysqli_stmt_store_result($stmtCek);

                    if (mysqli_stmt_num_rows($stmtCek) === 0) {
                        $pesanGagal = "Data dengan ID tersebut tidak ditemukan.";
                    }
                }

                mysqli_stmt_close($stmtCek);
            }
        }

        if ($pesanGagal === "") {
            $sqlDelete = "DELETE FROM tbl_kontak_2611500057 WHERE id = ?";
            $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);

            if (!$stmtDelete) {
                $pesanGagal = "Kueri penghapusan data gagal disiapkan.";
            } else {
                mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);

                if (!mysqli_stmt_execute($stmtDelete)) {
                    $pesanGagal = "Data gagal dihapus dari database.";
                }

                mysqli_stmt_close($stmtDelete);
            }
        }

        if ($pesanGagal === "") {
            $_SESSION["status_validasi"] = "Data berhasil dihapus.";
            unset($_SESSION["form_errors"]);
        } else {
            $_SESSION["form_errors"] = [$pesanGagal];
            unset($_SESSION["status_validasi"]);
        }

        header("Location: index.php#contact");
        exit;
    }

    // P14: Kunci id hanya dikirim oleh formulir edit.
    $modeUpdate = isset($_POST["id"]);
    $idUpdate = false;

    if ($modeUpdate) {
        $idPost = is_string($_POST["id"])
            ? trim($_POST["id"])
            : "";

        $idUpdate = filter_var(
            $idPost,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if ($idUpdate === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid."];

            header("Location: index.php#contact");
            exit;
        }
    }

    $nama = is_string($_POST["nama"] ?? null)
        ? trim($_POST["nama"])
        : "";

    $email = is_string($_POST["email"] ?? null)
        ? trim($_POST["email"])
        : "";

    $semesterForm = is_string($_POST["semester"] ?? null)
        ? trim($_POST["semester"])
        : "";

    $tanggal = is_string($_POST["tanggal"] ?? null)
        ? trim($_POST["tanggal"])
        : "";

    $jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
        ? trim($_POST["jenis_pesan"])
        : "";

    $prodi = is_string($_POST["prodi"] ?? null)
        ? trim($_POST["prodi"])
        : "";

    $pesan = is_string($_POST["pesan"] ?? null)
        ? trim($_POST["pesan"])
        : "";

    // Mengambil dan memvalidasi data checkbox.
    $minatInput = $_POST["minat"] ?? [];
    $minatValid = [];

    if (is_array($minatInput)) {
        foreach ($minatInput as $pilihan) {
            if (
                is_string($pilihan) &&
                in_array($pilihan, ["HTML", "CSS"], true)
            ) {
                $minatValid[] = $pilihan;
            }
        }
    }

    // Validasi nama.
    if (strlen($nama) < 3 || strlen($nama) > 50) {
        $errors[] = "Nama harus diisi 3 sampai 50 karakter.";
    }

    // Validasi email.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Alamat email tidak valid.";
    }

    // Validasi semester.
    $semesterValid = filter_var(
        $semesterForm,
        FILTER_VALIDATE_INT
    );

    if (
        $semesterValid === false ||
        $semesterValid < 1 ||
        $semesterValid > 14
    ) {
        $errors[] = "Semester harus berupa angka 1 sampai 14.";
    }

    // Validasi tanggal.
    $tanggalValid = false;

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
        $bagianTanggal = explode("-", $tanggal);

        $tanggalValid = checkdate(
            (int) $bagianTanggal[1],
            (int) $bagianTanggal[2],
            (int) $bagianTanggal[0]
        );
    }

    if (!$tanggalValid) {
        $errors[] = "Tanggal kunjungan tidak valid.";
    }

    // Validasi jenis pesan.
    if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
        $errors[] = "Jenis pesan tidak valid.";
    }

    // Validasi topik yang diminati.
    if (count($minatValid) === 0) {
        $errors[] = "Pilih minimal satu topik yang diminati.";
    }

    // Validasi program studi.
    if (!in_array($prodi, ["SI", "TI"], true)) {
        $errors[] = "Program studi tidak valid.";
    }

    // Validasi pesan.
    if ($pesan === "" || strlen($pesan) > 300) {
        $errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
    }

    // Menyimpan input agar bisa ditampilkan kembali jika ada kesalahan.
    $oldInput = [
        "nama" => $nama,
        "email" => $email,
        "semester" => $semesterForm,
        "tanggal" => $tanggal,
        "jenis_pesan" => $jenisPesan,
        "minat" => $minatValid,
        "prodi" => $prodi,
        "pesan" => $pesan
    ];

    // P14: Tujuan redirect dan kunci old input dibedakan per mode.
    $tujuan = "index.php#contact";
    $kunciOldInput = "old_input";

    if ($modeUpdate) {
        $oldInput["id"] = $idUpdate;
        $kunciOldInput = "old_input_edit";
    }

    if (count($errors) > 0) {
        $_SESSION["form_errors"] = $errors;
        $_SESSION[$kunciOldInput] = $oldInput;
        unset($_SESSION["status_validasi"]);

        if ($modeUpdate) {
            $tujuan = "index.php?id=" . $idUpdate . "#contact";
        }
    } elseif ($modeUpdate) {
        // P14: Memastikan record masih ada sebelum diubah.
        $minat = implode(", ", $minatValid);
        $pesanGagal = "";

        $sqlCek = "SELECT id FROM tbl_kontak_2611500057 WHERE id = ?";
        $stmtCek = mysqli_prepare($koneksi, $sqlCek);

        if (!$stmtCek) {
            $pesanGagal = "Kueri pemeriksaan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);

            if (!mysqli_stmt_execute($stmtCek)) {
                $pesanGagal = "Kueri pemeriksaan data gagal dijalankan.";
            } else {
                mysqli_stmt_store_result($stmtCek);

                if (mysqli_stmt_num_rows($stmtCek) === 0) {
                    $pesanGagal = "Data dengan ID tersebut tidak ditemukan.";
                }
            }

            mysqli_stmt_close($stmtCek);
        }

        if ($pesanGagal === "") {
            $sqlUpdate = "
                UPDATE tbl_kontak_2611500057
                SET nama = ?, email = ?, semester = ?, tanggal = ?,
                    jenis_pesan = ?, minat = ?, prodi = ?, pesan = ?
                WHERE id = ?
            ";

            $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);

            if (!$stmtUpdate) {
                $pesanGagal = "Kueri perubahan data gagal disiapkan.";
            } else {
                mysqli_stmt_bind_param(
                    $stmtUpdate,
                    "ssisssssi",
                    $nama,
                    $email,
                    $semesterValid,
                    $tanggal,
                    $jenisPesan,
                    $minat,
                    $prodi,
                    $pesan,
                    $idUpdate
                );

                if (!mysqli_stmt_execute($stmtUpdate)) {
                    $pesanGagal = "Perubahan data gagal disimpan ke database.";
                }

                mysqli_stmt_close($stmtUpdate);
            }
        }

        if ($pesanGagal === "") {
            $_SESSION["status_validasi"] = "Data berhasil diperbarui.";

            unset($_SESSION["form_errors"]);
            unset($_SESSION["old_input_edit"]);
        } else {
            $_SESSION["form_errors"] = [$pesanGagal];
            $_SESSION["old_input_edit"] = $oldInput;
            unset($_SESSION["status_validasi"]);

            $tujuan = "index.php?id=" . $idUpdate . "#contact";
        }
    } else {
        $minat = implode(", ", $minatValid);

        $sqlInsert = "
            INSERT INTO tbl_kontak_2611500057
            (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare($koneksi, $sqlInsert);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "ssisssss",
                $nama,
                $email,
                $semesterValid,
                $tanggal,
                $jenisPesan,
                $minat,
                $prodi,
                $pesan
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION["status_validasi"] =
                    "Data berhasil disimpan ke database.";

                unset($_SESSION["form_errors"]);
                unset($_SESSION["old_input"]);
            } else {
                $_SESSION["form_errors"] = [
                    "Data gagal disimpan ke database."
                ];

                $_SESSION["old_input"] = $oldInput;
                unset($_SESSION["status_validasi"]);
            }

            mysqli_stmt_close($stmt);
        } else {
            $_SESSION["form_errors"] = [
                "Kueri penyimpanan data gagal disiapkan."
            ];

            $_SESSION["old_input"] = $oldInput;
            unset($_SESSION["status_validasi"]);
        }
    }

    header("Location: " . $tujuan);
    exit;
}

// Mengambil pesan sementara dari session setelah redirect.
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$oldInputEdit = $_SESSION["old_input_edit"] ?? [];

// Menghapus data sementara agar hanya muncul satu kali.
unset($_SESSION["form_errors"]);
unset($_SESSION["status_validasi"]);
unset($_SESSION["old_input"]);
unset($_SESSION["old_input_edit"]);

// P13: Menentukan mode formulir dan status record.
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);

// P14: Old input edit hanya dipakai untuk record dengan ID yang sama.
$pakaiOldInputEdit = $recordDitemukan
    && ($oldInputEdit["id"] ?? null) === (int) $dataEdit["id"];

// Menentukan sumber nilai awal formulir.
if ($pakaiOldInputEdit) {
    $nilaiForm = $oldInputEdit;
} elseif ($recordDitemukan) {
    $nilaiForm = $dataEdit;
} else {
    $nilaiForm = $oldInput;
}

// Mengubah data minat dari database menjadi larik untuk checkbox.
if ($recordDitemukan && !$pakaiOldInputEdit) {
    $minatForm = array_map("trim", explode(",", $dataEdit["minat"]));
} else {
    $minatForm = $nilaiForm["minat"] ?? [];
}

// P6
$nim = "2611500057";
$namaMahasiswa = "Cantika";
$programStudi = "TI";
$tahunAkademik = "2026/2027";
$semester = 2;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";

$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;

$statusSemester = ($semesterValid && $statusAktif)
    ? "Sesuai rentang"
    : "Perlu diperiksa";

if ($semester < 3) {
    $keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
    $keteranganSemester = "Semester menengah";
} else {
    $keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI")
    ? "Sistem Informasi"
    : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

switch ($programStudi) {
    case "SI":
        $fokusProgramStudi = "Sistem informasi dan proses bisnis";
        break;

    case "TI":
        $fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
        break;

    default:
        $fokusProgramStudi = "Belum ditentukan";
}

// P9
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="header-top">
            <h1>Profil Mahasiswa</h1>

            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka navigasi"
                aria-controls="navMenu"
                aria-expanded="false">
                &#9776;
            </button>
        </div>

        <nav>
            <ul id="navMenu">
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="home">
            <h2>Selamat Datang</h2>

            <p>
                Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari
                mata kuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong>
                pada tahun akademik <?= bersihkan($tahunAkademik); ?>.
            </p>

            <img
                src="img/foto-profil.jpeg"
                alt="Foto profil Cantika">
        </section>

        <section id="about">
            <h2>Tentang Saya</h2>

            <article>
                <h3>Profil Singkat</h3>

                <p>
                    Program Studi:
                    <?= bersihkan($namaProdi . " (" . $programStudi . ")"); ?>
                </p>

                <p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
                <p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
                <p>Semester: <?= bersihkan($semester . " (" . $keteranganSemester . ")"); ?></p>
                <p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
                <p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
                <p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>

                <p>
                    Catatan tambahan:
                    <?= $catatanTambahan === null
                        ? "Belum ada"
                        : bersihkan($catatanTambahan); ?>
                </p>

                <h3>Target Belajar (Perulangan for)</h3>
                <ol>
                    <?php
                    for ($i = 1; $i <= 5; $i++) {
                        echo "<li>Target belajar ke-" . $i . ": ";

                        switch ($i) {
                            case 1:
                                echo "Memahami sintaks dasar PHP.";
                                break;
                            case 2:
                                echo "Menggunakan variabel dan konstanta.";
                                break;
                            case 3:
                                echo "Menerapkan operator dan percabangan.";
                                break;
                            case 4:
                                echo "Menggunakan perulangan for dan while.";
                                break;
                            default:
                                echo "Belum dipetakan";
                                break;
                        }

                        echo "</li>";
                    }
                    ?>
                </ol>

                <!-- P9 -->
                <h3>Teknologi Web yang Dipelajari</h3>

                <p>
                    Teknologi pertama yang dipelajari:
                    <?= bersihkan($teknologiWeb[0]); ?>
                </p>

                <p>Daftar teknologi yang dipelajari:</p>
                <ul>
                    <?php foreach ($teknologiWeb as $teknologi): ?>
                        <li><?= bersihkan($teknologi); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h3>Semester (Perulangan while)</h3>
                <ol>
                    <?php
                    $nomorSemester = 1;

                    while ($nomorSemester <= 3) {
                        echo "<li>Semester " . $nomorSemester . "</li>";
                        $nomorSemester++;
                    }
                    ?>
                </ol>
            </article>
        </section>

        <section id="contact">
            <h2>Kontak</h2>

            <p>
                Kunjungi
                <a
                    target="_blank"
                    rel="noopener noreferrer"
                    href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">
                    profil GitHub saya
                </a>.
            </p>

            <?php if (count($errors) > 0): ?>
                <ul class="form-feedback-error">
                    <?php foreach ($errors as $error): ?>
                        <li><?= bersihkan($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif ($statusValidasi !== ""): ?>
                <p class="form-feedback-success">
                    <?= bersihkan($statusValidasi); ?>
                </p>
            <?php endif; ?>

            <form
                id="contactForm"
                class="js-contact-form <?= $modeEdit ? 'form-edit' : 'form-tambah' ?>"
                <?= (!$modeEdit || $recordDitemukan) ? 'data-validation="contact"' : '' ?>
                action="index.php"
                method="post"
                novalidate
                <?= ($modeEdit && !$recordDitemukan) ? 'onsubmit="return false;"' : '' ?>>

                <p class="form-feedback" data-form-feedback aria-live="polite"></p>

                <?php if ($recordDitemukan): ?>
                    <!-- P14: Kunci utama record yang diubah -->
                    <input
                        type="hidden"
                        name="id"
                        value="<?= bersihkan($dataEdit["id"]); ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label><br>
                    <input
                        class="input-form"
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        minlength="3"
                        maxlength="50"
                        required
                        value="<?= bersihkan($nilaiForm["nama"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email</label><br>
                    <input
                        class="input-form"
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        required
                        value="<?= bersihkan($nilaiForm["email"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label><br>
                    <input
                        class="input-form"
                        type="number"
                        id="semester"
                        name="semester"
                        min="1"
                        max="14"
                        required
                        value="<?= bersihkan($nilaiForm["semester"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Kunjungan</label><br>
                    <input
                        class="input-form"
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        required
                        value="<?= bersihkan($nilaiForm["tanggal"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <p>Jenis Pesan</p>

                    <input
                        type="radio"
                        id="pertanyaan"
                        name="jenis_pesan"
                        value="pertanyaan"
                        required
                        <?= ($nilaiForm["jenis_pesan"] ?? "") === "pertanyaan" ? "checked" : ""; ?>>
                    <label for="pertanyaan">Pertanyaan</label>

                    <input
                        type="radio"
                        id="saran"
                        name="jenis_pesan"
                        value="saran"
                        <?= ($nilaiForm["jenis_pesan"] ?? "") === "saran" ? "checked" : ""; ?>>
                    <label for="saran">Saran</label>
                </div>

                <div class="form-group">
                    <p>Topik yang Diminati</p>

                    <input
                        type="checkbox"
                        id="minat-html"
                        name="minat[]"
                        value="HTML"
                        <?= in_array("HTML", $minatForm, true) ? "checked" : ""; ?>>
                    <label for="minat-html">HTML</label>

                    <input
                        type="checkbox"
                        id="minat-css"
                        name="minat[]"
                        value="CSS"
                        <?= in_array("CSS", $minatForm, true) ? "checked" : ""; ?>>
                    <label for="minat-css">CSS</label>
                </div>

                <div class="form-group">
                    <label for="prodi">Program Studi</label><br>
                    <select class="input-form" id="prodi" name="prodi" required>
                        <option value="">-- Pilih Program Studi --</option>
                        <option
                            value="SI"
                            <?= ($nilaiForm["prodi"] ?? "") === "SI" ? "selected" : ""; ?>>
                            Sistem Informasi
                        </option>
                        <option
                            value="TI"
                            <?= ($nilaiForm["prodi"] ?? "") === "TI" ? "selected" : ""; ?>>
                            Teknik Informatika
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label><br>
                    <textarea
                        class="input-form"
                        id="pesan"
                        name="pesan"
                        maxlength="300"
                        placeholder="Tulis pesan Anda"
                        required><?= bersihkan($nilaiForm["pesan"] ?? ""); ?></textarea>
                </div>

                <?php if ($recordDitemukan): ?>
                    <button type="submit">Simpan Perubahan</button>
                    <a href="index.php#contact">Batal</a>
                <?php elseif ($modeEdit): ?>
                    <p><a href="index.php#contact">Kembali ke formulir tambah</a></p>
                <?php else: ?>
                    <button type="submit">Kirim</button>
                    <button type="reset">Batal</button>
                <?php endif; ?>
            </form>

            <article id="hasilKontak" class="submission-result" aria-live="polite">
                <h3>Data Kontak dari Basis Data</h3>

                <?php if (isset($_GET["id"])): ?>
                    <p><?= bersihkan($pesanEdit); ?></p>
                <?php endif; ?>

                <?php if (count($dataKontak) > 0): ?>
                    <?php foreach ($dataKontak as $data): ?>
                        <section>
                            <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>

                            <!-- P13 -->
                            <p>
                                <a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">
                                    Edit
                                </a>
                            </p>

                            <!-- P15: Formulir hapus dikirim melalui POST -->
                            <form class="form-hapus" action="index.php" method="post">
                                <input
                                    type="hidden"
                                    name="hapus_id"
                                    value="<?= bersihkan($data["id"]); ?>">
                                <button type="submit">Hapus</button>
                            </form>

                            <p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
                            <p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
                            <p><strong>Semester:</strong> <?= bersihkan($data["semester"]); ?></p>
                            <p><strong>Tanggal:</strong> <?= bersihkan($data["tanggal"]); ?></p>
                            <p><strong>Jenis pesan:</strong> <?= bersihkan($data["jenis_pesan"]); ?></p>
                            <p><strong>Minat:</strong> <?= bersihkan($data["minat"]); ?></p>
                            <p><strong>Program studi:</strong> <?= bersihkan($data["prodi"]); ?></p>
                            <p><strong>Pesan:</strong> <?= bersihkan($data["pesan"]); ?></p>
                        </section>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Belum ada data kontak yang tersimpan.</p>
                <?php endif; ?>
            </article>
        </section>
    </main>

    <footer>
        <p>
            &copy; <?= date("Y"); ?>
            <?= bersihkan($namaMahasiswa); ?>
            [<?= bersihkan($nim); ?>]
        </p>
    </footer>

    <script src="script.js"></script>
</body>

</html>