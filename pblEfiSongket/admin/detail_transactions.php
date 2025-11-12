<?php
// Start session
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

// Ambil data order berdasarkan order_id
if (isset($_GET['order_id'])) {
    $orderId = $_GET['order_id'];

    $stmt = $pdo->prepare("SELECT o.id, o.user_id, u.fullname, o.payment_method, o.total_price, o.address, o.status, o.image_bukti, o.created_at 
                           FROM orders o
                           JOIN users u ON o.user_id = u.id
                           WHERE o.id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
        $_SESSION['message'] = "Order not found!";
        header("Location: index.php?p=manage_transactions");
        exit;
    }
} else {
    $_SESSION['message'] = "No order ID provided!";
    header("Location: index.php?p=manage_transactions");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <h1 class="mb-4">Transaction Details</h1>

        <table class="table table-bordered">
            <tr>
                <th>Order ID</th>
                <td><?= htmlspecialchars($order['id']) ?></td>
            </tr>
            <tr>
                <th>Nama</th>
                <td><?= htmlspecialchars($order['fullname']) ?></td>
            </tr>
            <tr>
                <th>Jenis Pembayaran</th>
                <td><?= htmlspecialchars($order['payment_method']) ?></td>
            </tr>
            <tr>
                <th>Total Harga</th>
                <td>Rp<?= number_format($order['total_price'], 0, ',', '.') ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td><?= htmlspecialchars($order['address']) ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?= htmlspecialchars($order['status']) ?></td>
            </tr>
            <tr>
                <th>Created At</th>
                <td><?= htmlspecialchars($order['created_at']) ?></td>
            </tr>
            <tr>
                <th>Bukti Pembayaran</th>
                <td>
                    <?php if (!empty($order['image_bukti'])): ?>
                        <img src="../uploads/payment_proofs/<?= htmlspecialchars($order['image_bukti']) ?>" alt="Proof" style="width: 200px; height: auto; object-fit: cover;">
                    <?php else: ?>
                        No Proof Available
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <!-- Kembali ke Halaman Manage Transactions -->
        <a href="index.php?p=manage_transactions" class="btn btn-primary">Back to Manage Transactions</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
