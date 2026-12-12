<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

$pesan = "";

if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['simpan'])) {

    // mengambil data dari form
    $nama_ikan = trim($_POST['nama_ikan'] ?? '');
    $ciri_ciri = trim($_POST['ciri_ciri'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $ukuran = trim($_POST['ukuran'] ?? '');
    $asal = trim($_POST['asal'] ?? '');
    $sifat = trim($_POST['sifat'] ?? '');
    $perawatan = $_POST['perawatan'] ?? '';

    // validasi data
    if (!is_string($_POST['token'] ?? null) ||
        !hash_equals($_SESSION['token'], $_POST['token'])) {
        $pesan = "Permintaan tidak valid.";
    }
    elseif ($nama_ikan == "" || $ciri_ciri == "" ||
            $deskripsi == "" || $ukuran == "" ||
            $asal == "" || $sifat == "" ||
            !in_array($perawatan, ["Mudah", "Sedang", "Sulit"], true)) {
        $pesan = "Semua data harus diisi dengan benar.";
    }
    elseif ($_FILES['gambar']['error'] != UPLOAD_ERR_OK) {
        $pesan = "Foto gagal diupload.";
    }
    elseif ($_FILES['gambar']['size'] > 2000000) {
        $pesan = "Ukuran foto maksimal 2 MB.";
    }

    // upload foto
    if ($pesan == "") {

        $tmp = $_FILES['gambar']['tmp_name'];
        $folder = "../../uploads/";
        $tipe = mime_content_type($tmp);

        $format = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp"
        ];

        if (!isset($format[$tipe]) || !getimagesize($tmp)) {
            $pesan = "Format foto tidak sesuai.";
        }
        else {
            $foto_baru = uniqid() . "." . $format[$tipe];
            $gambar = "uploads/" . $foto_baru;

            if (!move_uploaded_file($tmp, $folder . $foto_baru)) {
                $pesan = "Gagal menyimpan foto.";
            }
        }
    }

    // proses insert ke database
    if ($pesan == "") {

        $query = "INSERT INTO ikan
                  (nama_ikan, ciri_ciri, deskripsi, ukuran,
                   asal, sifat, perawatan, gambar)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        try {
            $stmt = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param($stmt, "ssssssss",
                $nama_ikan, $ciri_ciri, $deskripsi,
                $ukuran, $asal, $sifat, $perawatan, $gambar
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: ikan.php");
                exit();
            }
        }
        catch (mysqli_sql_exception $e) {
            $pesan = "Gagal menyimpan data.";
        }

        unlink($folder . $foto_baru);
        $pesan = "Gagal menyimpan data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ikan - iCup</title>
    <link rel="stylesheet" href="../../css/adminStyles.css">
</head>

<body>

    <div class="sidebar">
        <h2>iCup Admin 🐟</h2>

        <ul>
            <li><a href="Dashboard.php">Dashboard</a></li>
            <li><a href="ikan.php">Data Ikan</a></li>
            <li><a href="../../index.php">Lihat Website</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Tambah Data Ikan</h1>
        </header>

        <section class="form-data">

            <p><?= htmlspecialchars($pesan); ?></p>

            <form action="" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="token" value="<?= $_SESSION['token']; ?>">

                <label>Nama Ikan</label>
                <br>
                <input type="text" name="nama_ikan" maxlength="100" required>
                <br><br>

                <label>Ciri-ciri</label>
                <br>
                <input type="text" name="ciri_ciri" maxlength="100" required>
                <br><br>

                <label>Deskripsi</label>
                <br>
                <textarea name="deskripsi" rows="4" required></textarea>
                <br><br>

                <label>Ukuran</label>
                <br>
                <input type="text" name="ukuran" maxlength="50" required>
                <br><br>

                <label>Asal</label>
                <br>
                <input type="text" name="asal" maxlength="100" required>
                <br><br>

                <label>Sifat</label>
                <br>
                <input type="text" name="sifat" maxlength="50" required>
                <br><br>

                <label>Perawatan</label>
                <br>
                <select name="perawatan" required>
                    <option value="">Pilih perawatan</option>
                    <option value="Mudah">Mudah</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Sulit">Sulit</option>
                </select>
                <br><br>

                <label>Foto Ikan</label>
                <br>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                <br><br>

                <button type="submit" name="simpan">Simpan</button>

                <a href="ikan.php">Kembali</a>

            </form>
        </section>
    </div>

</body>
</html>