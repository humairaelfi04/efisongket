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

// Memastikan bahwa order_id ada dalam URL
if (isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    // Memeriksa apakah order_id valid di database dan menghitung total
    $stmt = $pdo->prepare("
        SELECT o.*, SUM(oi.price * oi.quantity) AS total_price
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        WHERE o.id = ?
        GROUP BY o.id
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($order) {
        // Menampilkan detail pesanan
        echo "<h1>Detail Pesanan #{$order['id']}</h1>";
        echo "<p>Status: {$order['status']}</p>";
        echo "<p>Nama Pelanggan: " . htmlspecialchars($order['full_name']) . "</p>";
        echo "<p>Alamat: " . htmlspecialchars($order['address']) . "</p>";
        echo "<p>Total: Rp" . number_format($order['total_price'], 0, ',', '.') . "</p>";

        // Cek apakah transaksi untuk pesanan ini sudah ada
        $checkStmt = $pdo->prepare("SELECT * FROM transactions WHERE order_id = ?");
        $checkStmt->execute([$orderId]);
        $existingTransaction = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if (!$existingTransaction) {
            // Simpan data transaksi ke tabel transactions
            $userId = 1;  // Ganti dengan ID pengguna yang sesuai (misalnya dari sesi login)
            $totalPrice = $order['total_price'];
            $status = $order['status']; // Misalnya status "pending", "completed", dsb.

            $insertStmt = $pdo->prepare("INSERT INTO transactions (order_id, user_id, total_price, status) VALUES (?, ?, ?, ?)");
            $insertStmt->execute([$orderId, $userId, $totalPrice, $status]);

            echo "<p>Transaksi berhasil disimpan ke database.</p>";
        } 
        else 
        {
            echo "<p>Transaksi untuk pesanan ini sudah ada.</p>";
        }
    } 
    else 
    {
        echo "ID pesanan tidak ditemukan.";
    }
    header("Location: index.php");
    exit;
    
}
?>
