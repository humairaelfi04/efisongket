<?php
// Konfigurasi database
$host = 'localhost';
$dbname = 'efisongket';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Pastikan parameter id tersedia
if (isset($_GET['id'])) {
    $cartId = $_GET['id'];

    // Hapus item dari tabel keranjang
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->execute([$cartId]);

    // Redirect kembali ke halaman keranjang
    header("Location: keranjang.php");
    exit;
} else {
    // Jika tidak ada ID, redirect ke keranjang dengan pesan error
    header("Location: keranjang.php?error=invalid_id");
    exit;
}
?>
