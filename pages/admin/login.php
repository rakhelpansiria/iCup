<?php
session_start();
include '../../config/koneksi.php';

$pesan = "";

if (isset($_POST['login'])){
    $input = trim($_POST['username']);
    $password = $_POST['password'];

    // cek apakah input berupa email atau username
    if (filter_var($input, FILTER_VALIDATE_EMAIL)){
        $query = "SELECT * FROM users WHERE email = ?";
    }
    else {
        $query = "SELECT * FROM users WHERE username = ?";
    }

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $input);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])){
            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            $_SESSION['username'] = $row['username'];

            // arahkan ke dashboard admin
            header("Location: Dashboard.php");
            exit();
        }
    }

    $pesan = "Username, email atau password salah.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - iCup</title>
    <link rel="stylesheet" href="../../css/adminStyles.css">
</head>

<body>
    <div class="login">
        <h1>iCup 🐟</h1>
        <h2>Login Admin</h2>

        <p><?= htmlspecialchars($pesan); ?></p>

        <form method="POST" action="">
            <label>Username / Email</label>
            <br>
            <input type="text" name="username" required>
            <br><br>

            <label>Password</label>
            <br>
            <input type="password" name="password" required>
            <br><br>

            <button type="submit" name="login">Login</button>
        </form>

        <p>
            <a href="../../index.php">Kembali ke Beranda</a>
        </p>
    </div>
</body>
</html>