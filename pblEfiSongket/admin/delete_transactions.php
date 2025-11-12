<?php
// Check if session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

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

// Get the order id from the URL
if (isset($_GET['id'])) {
    $orderId = $_GET['id'];

    // Delete the order
    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);

    // Set a success message
    $_SESSION['message'] = "Order deleted successfully!";
} else {
    $_SESSION['message'] = "Invalid order ID.";
}

header("Location: index.php?p=manage_transactions");
exit;
