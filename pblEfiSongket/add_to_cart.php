<?php
// Memulai sesi
session_start();
require 'config.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil user_id dari sesi
$userId = $_SESSION['user_id'];

// Ambil data keranjang dari database
$stmt = $pdo->prepare("
    SELECT c.id AS cart_id, p.id AS product_id, p.name, p.image, p.price, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Cek apakah ada pesan notifikasi yang perlu ditampilkan
$notificationMessage = '';
if (isset($_SESSION['notification'])) {
    $notificationMessage = $_SESSION['notification'];
    unset($_SESSION['notification']); // Hapus setelah ditampilkan
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cart-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }
        .total-price {
            font-weight: bold;
            color: #007bff;
        }
        /* Style for the notification */
        .notification {
            display: none;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #28a745;
            color: white;
            padding: 15px;
            border-radius: 5px;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .notification.show {
            display: block;
            opacity: 1;
        }
    </style>
</head>
<body>
<?php include 'nav.php'; ?>

    <!-- Notification -->
    <?php if ($notificationMessage): ?>
        <div id="notification" class="notification show">
            <?= htmlspecialchars($notificationMessage) ?>
        </div>
    <?php endif; ?>

    <div class="container my-5">
        <h1 class="mb-4">Keranjang Belanja</h1>
        <?php if (count($cartItems) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalPrice = 0;
                    foreach ($cartItems as $item): 
                        $subtotal = $item['price'] * $item['quantity'];
                        $totalPrice += $subtotal;
                    ?>
                        <tr>
                            <td>
                                <img src="admin/uploads/<?= htmlspecialchars($item['image']) ?>" class="cart-img" alt="<?= htmlspecialchars($item['name']) ?>">
                            </td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td>Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($item['quantity']) ?></td>
                            <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td>
                                <a href="delete_cart_item.php?id=<?= htmlspecialchars($item['cart_id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus item dari keranjang?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end">Total</td>
                        <td colspan="2" class="total-price">Rp<?= number_format($totalPrice, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
            <div class="text-end">
                <a href="checkout.php" class="btn btn-success">Pesan sekarang</a>
                <a href="products.php" class="btn btn-warning">Lanjut Belanja</a>
            </div>
        <?php else: ?>
            <p class="text-center">Keranjang Anda kosong. <a href="products.php">Belanja sekarang!</a></p>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide notification after 3 seconds
        setTimeout(function() {
            var notification = document.getElementById('notification');
            if (notification) {
                notification.classList.remove('show');
            }
        }, 3000); // 3 seconds
    </script>
</body>
</html>
