<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

$query = "SELECT COUNT(*) AS total FROM ikan";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - iCup</title>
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
            <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</h1>
            <p>Anda sedang berada di halaman dashboard iCup.</p>
        </header>

        <section class="cards">
            <div class="card">
                <h3>Total Jenis Cupang</h3>
                <p><?php echo $data['total']; ?></p>
            </div>
        </section>
    </div>

</body>
</html>