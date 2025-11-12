<?php
session_start();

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

// Check if transaction ID is set in the session
if (!isset($_SESSION['transaction_id'])) {
    die("Transaction ID is missing.");
    if (!isset($_SESSION['transaction_id'])) {
    header('Location: checkout.php');
    exit;
}
if (!isset($_SESSION['transaction_id'])) {
    header('Location: checkout.php');
    exit;
}


}

// Get the transaction ID from session
$transactionId = $_SESSION['transaction_id'];

// Fetch transaction details
$stmt = $pdo->prepare("SELECT t.id, t.total_price, t.created_at, u.name AS full_name
                       FROM transactions t
                       JOIN users u ON t.user_id = u.id
                       WHERE t.id = ?");
$stmt->execute([$transactionId]);
$transaction = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch the items in the transaction
$stmt = $pdo->prepare("SELECT p.name, p.price, ti.quantity, (p.price * ti.quantity) AS subtotal
                       FROM transaction_items ti
                       JOIN products p ON ti.product_id = p.id
                       WHERE ti.transaction_id = ?");
$stmt->execute([$transactionId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero {
            background-color: #007bff;
            color: white;
            padding: 30px 20px;
            border-radius: 8px;
            text-align: center;
        }
        .summary-card {
            background-color: #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .btn-custom {
            border-radius: 50px;
        }
    </style>
</head>
<body>
    <?php include 'nav.php'; ?>

    <div class="container my-5">
        <div class="hero">
            <h1>Order Successful!</h1>
            <p>Your order has been placed successfully. Thank you for shopping with us!</p>
        </div>

        <?php if ($transaction): ?>
            <div class="summary-card mt-4">
                <h4>Order Summary</h4>
                <p><strong>Name:</strong> <?= htmlspecialchars($transaction['full_name']) ?></p>
                <p><strong>Order ID:</strong> <?= htmlspecialchars($transaction['id']) ?></p>
                <p><strong>Date:</strong> <?= htmlspecialchars($transaction['created_at']) ?></p>
                <p><strong>Total Price:</strong> Rp<?= number_format($transaction['total_price'], 0, ',', '.') ?></p>
            </div>

            <h4>Order Details</h4>
            <table class="table table-striped table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td>Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($item['quantity']) ?></td>
                            <td>Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-primary btn-custom">Continue Shopping</a>
                <a href="order_history.php" class="btn btn-secondary btn-custom">View Order History</a>
            </div>
        <?php else: ?>
            <div class="alert alert-danger mt-4">
                Order not found. Please try again later.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>