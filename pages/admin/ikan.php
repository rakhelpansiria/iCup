<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

$queryikan = "SELECT * FROM ikan ORDER BY id_ikan DESC";
$ikan = mysqli_query($conn, $queryikan);

if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ikan - iCup</title>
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
            <h1>Data Ikan Cupang</h1>
            <p>Kelola informasi jenis ikan cupang.</p>
            <a href="tambahikan.php">+ Tambah Ikan</a>
        </header>

        <section class="tabel">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Ikan</th>
                    <th>Ciri-ciri</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>

                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($ikan)) {
                ?>

                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_ikan']); ?></td>
                        <td><?= htmlspecialchars($row['ciri_ciri']); ?></td>

                        <td>
                            <img src="../../<?= htmlspecialchars($row['gambar']); ?>" alt="Foto cupang" width="80">
                        </td>

                        <td>
                            <a href="editikan.php?id=<?= $row['id_ikan']; ?>">Edit</a>

                            <form method="POST" action="hapusikan.php" onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                <input type="hidden" name="id" value="<?= $row['id_ikan']; ?>">
                                <input type="hidden" name="token" value="<?= $_SESSION['token']; ?>">

                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>

                <?php } ?>

            </table>
        </section>
    </div>

</body>
</html>