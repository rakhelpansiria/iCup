<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
include 'config/koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

$query = "SELECT * FROM ikan WHERE id_ikan = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<?php if ($row) { ?>

    <section class="hero">
        <img src="<?= htmlspecialchars($row['gambar']); ?>" alt="Ikan cupang">

        <div>
            <h2><?= htmlspecialchars($row['nama_ikan']); ?></h2>

            <p><?= htmlspecialchars($row['deskripsi']); ?></p>

            <p>Ciri-ciri: <?= htmlspecialchars($row['ciri_ciri']); ?></p>
            <p>Ukuran: <?= htmlspecialchars($row['ukuran']); ?></p>
            <p>Asal: <?= htmlspecialchars($row['asal']); ?></p>
            <p>Sifat: <?= htmlspecialchars($row['sifat']); ?></p>
            <p>Perawatan: <?= htmlspecialchars($row['perawatan']); ?></p>

            <a class="tombol" href="jenis.php">Kembali</a>
        </div>
    </section>

<?php } else { ?>

    <section>
        <p>Data ikan tidak ditemukan.</p>
        <a href="jenis.php">Kembali</a>
    </section>

<?php } ?>

<?php include 'includes/footer.php'; ?>