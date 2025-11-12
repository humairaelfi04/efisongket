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

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data dari tabel cart yang terkait dengan produk
    $stmt = $pdo->prepare("DELETE FROM cart WHERE product_id = ?");
    $stmt->execute([$id]);

    // Hapus gambar terkait produk jika ada
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product && file_exists("uploads/" . $product['image'])) {
        unlink("uploads/" . $product['image']); // Menghapus gambar
    }

    // Hapus produk dari database
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php?p=manage_product"); // Redirect ke halaman manage_product setelah menghapus

    exit;
}
?>
