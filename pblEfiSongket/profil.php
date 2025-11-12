<?php
session_start();

// Redirect ke login jika belum login
if (!isset($_SESSION['fullname'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profil</title>
</head>
<body>
    <h1>Selamat Datang, <?= htmlspecialchars($_SESSION['fullname']) ?></h1>
    <p>Ini adalah halaman profil Anda.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
