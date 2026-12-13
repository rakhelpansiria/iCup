<?php

// hanya bisa dijalankan melalui terminal
if (PHP_SAPI != "cli"){
    exit("Akses tidak diizinkan.");
}

include 'config/koneksi.php';

// cek akun admin
$cek = mysqli_query($conn, "SELECT id FROM users LIMIT 1");

if (mysqli_num_rows($cek) > 0){
    exit("Akun admin sudah ada.");
}

// memasukkan data admin
echo "Username: ";
$username = trim(fgets(STDIN));

echo "Email: ";
$email = trim(fgets(STDIN));

echo "Nama lengkap: ";
$nama_lengkap = trim(fgets(STDIN));

echo "Password: ";
$password = rtrim(fgets(STDIN), "\r\n");

// validasi data
if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 100 ||
    $nama_lengkap == "" ||
    strlen($nama_lengkap) > 100 ||
    strlen($password) < 8 ||
    strlen($password) > 72){
    exit("Data akun tidak valid.");
}

// membuat password hash
$password = password_hash($password, PASSWORD_DEFAULT);

// membuat akun admin
$query = "INSERT INTO users (username, email, password, nama_lengkap)
          VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $password, $nama_lengkap);

if (mysqli_stmt_execute($stmt)){
    echo "Akun Admin Berhasil Dibuat!";
}
else {
    echo "Gagal Membuat Akun!";
}

?>