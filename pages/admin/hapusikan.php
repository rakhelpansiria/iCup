<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include '../../config/koneksi.php';

// cek metode pengiriman data
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ikan.php");
    exit();
}

// cek token keamanan
if (!isset($_SESSION['token']) || 
    !isset($_POST['token']) ||
    !is_string($_POST['token']) ||
    !hash_equals($_SESSION['token'], $_POST['token'])) {
    die("Permintaan tidak valid.");
}

// mengambil id ikan
$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    die("ID ikan tidak valid.");
}

// proses hapus data
$query = "DELETE FROM ikan WHERE id_ikan = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ikan.php");
    exit();
}
else {
    echo "Gagal menghapus data.";
}
?>