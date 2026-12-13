<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
$pesan = "";

// mengambil data ikan
$ikan = mysqli_query($conn, "SELECT * FROM ikan WHERE id_ikan = '$id'");
$data = mysqli_fetch_assoc($ikan);

if (!$data) {
    header("Location: ikan.php");
    exit();
}

if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// proses edit data
if (isset($_POST['update'])) {

    $nama_ikan = trim($_POST['nama_ikan']);
    $ciri_ciri = trim($_POST['ciri_ciri']);
    $deskripsi = trim($_POST['deskripsi']);
    $ukuran = trim($_POST['ukuran']);
    $asal = trim($_POST['asal']);
    $sifat = trim($_POST['sifat']);
    $perawatan = $_POST['perawatan'];
    $gambar = $data['gambar'];

    // validasi input
    if (!isset($_POST['token']) ||
        !is_string($_POST['token']) ||
        !hash_equals($_SESSION['token'], $_POST['token'])) {
        $pesan = "Permintaan tidak valid.";
    }
    elseif ($nama_ikan == "" || $ciri_ciri == "" || $deskripsi == "" ||
            $ukuran == "" || $asal == "" || $sifat == "" ||
            !in_array($perawatan, ["Mudah", "Sedang", "Sulit"], true)) {
        $pesan = "Semua data wajib diisi dengan benar.";
    }

    // cek apakah ada foto baru
    if ($pesan == "" && $_FILES['gambar']['error'] != UPLOAD_ERR_NO_FILE) {

        if ($_FILES['gambar']['error'] != UPLOAD_ERR_OK) {
            $pesan = "Foto gagal diupload.";
        }
        elseif ($_FILES['gambar']['size'] > 2000000) {
            $pesan = "Ukuran foto maksimal 2 MB.";
        }
        else {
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

                if (move_uploaded_file($tmp, $folder . $foto_baru)) {
                    $gambar = "uploads/" . $foto_baru;
                }
                else {
                    $pesan = "Gagal menyimpan foto.";
                }
            }
        }
    }

    // update data ikan
    if ($pesan == "") {

        $query = "UPDATE ikan SET
                  nama_ikan = ?,
                  ciri_ciri = ?,
                  deskripsi = ?,
                  ukuran = ?,
                  asal = ?,
                  sifat = ?,
                  perawatan = ?,
                  gambar = ?
                  WHERE id_ikan = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "ssssssssi",
            $nama_ikan,
            $ciri_ciri,
            $deskripsi,
            $ukuran,
            $asal,
            $sifat,
            $perawatan,
            $gambar,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: ikan.php");
            exit();
        }
        else {
            $pesan = "Gagal mengubah data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ikan - iCup</title>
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
            <h1>Edit Data Ikan</h1>
            <p>Ubah informasi jenis ikan cupang.</p>
        </header>

        <section class="form-data">

            <p><?= htmlspecialchars($pesan); ?></p>

            <form action="" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="token" value="<?= $_SESSION['token']; ?>">

                <label>Nama Ikan</label>
                <br>
                <input type="text" name="nama_ikan" value="<?= htmlspecialchars($data['nama_ikan']); ?>" maxlength="100" required>
                <br><br>

                <label>Ciri-ciri</label>
                <br>
                <input type="text" name="ciri_ciri" value="<?= htmlspecialchars($data['ciri_ciri']); ?>" maxlength="100" required>
                <br><br>

                <label>Deskripsi</label>
                <br>
                <textarea name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                <br><br>

                <label>Ukuran</label>
                <br>
                <input type="text" name="ukuran" value="<?= htmlspecialchars($data['ukuran']); ?>" maxlength="50" required>
                <br><br>

                <label>Asal</label>
                <br>
                <input type="text" name="asal" value="<?= htmlspecialchars($data['asal']); ?>" maxlength="100" required>
                <br><br>

                <label>Sifat</label>
                <br>
                <input type="text" name="sifat" value="<?= htmlspecialchars($data['sifat']); ?>" maxlength="50" required>
                <br><br>

                <label>Perawatan</label>
                <br>
                <select name="perawatan" required>
                    <option value="Mudah" <?= $data['perawatan'] == 'Mudah' ? 'selected' : ''; ?>>Mudah</option>
                    <option value="Sedang" <?= $data['perawatan'] == 'Sedang' ? 'selected' : ''; ?>>Sedang</option>
                    <option value="Sulit" <?= $data['perawatan'] == 'Sulit' ? 'selected' : ''; ?>>Sulit</option>
                </select>
                <br><br>

                <label>Foto Saat Ini</label>
                <br>
                <img src="../../<?= htmlspecialchars($data['gambar']); ?>" alt="Foto cupang" width="120">
                <br><br>

                <label>Ganti Foto</label>
                <br>
                <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

                <p>Kosongkan jika tidak ingin mengganti foto.</p>

                <button type="submit" name="update">Simpan Perubahan</button>

                <a href="ikan.php">Kembali</a>

            </form>
        </section>
    </div>

</body>
</html>