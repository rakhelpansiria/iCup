<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
include 'config/koneksi.php';

$query = "SELECT * FROM ikan ORDER BY id_ikan ASC";
$data = mysqli_query($conn, $query);
?>

<section>
    <h2>Jenis Ikan Cupang</h2>
    <p class="sub">Kenali berbagai jenis ikan cupang.</p>

    <input type="text" id="cari" class="cari" placeholder="Cari jenis cupang...">

    <div class="daftar">

        <?php while ($row = mysqli_fetch_assoc($data)){ ?>

            <div class="kartu">
                <img src="<?= htmlspecialchars($row['gambar']); ?>" alt="Ikan cupang">

                <div class="isi">
                    <h3><?= htmlspecialchars($row['nama_ikan']); ?></h3>

                    <p><?= htmlspecialchars($row['ciri_ciri']); ?></p>

                    <a class="tombol" href="detailjenis.php?id=<?= $row['id_ikan']; ?>">
                        Lihat Detail
                    </a>
                </div>
            </div>

        <?php } ?>

    </div>

    <p class="pesan" id="pesan">Ikan tidak ditemukan.</p>
</section>

<script src="js/script.js"></script>

<?php include 'includes/footer.php'; ?>