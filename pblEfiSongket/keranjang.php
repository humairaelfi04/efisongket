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
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f0f0;
        }

        .cart-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .cart-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .total-price {
            font-weight: 700;
            font-size: 1.5rem;
            color: #e63946;
        }

        .notification {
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
            opacity: 1;
        }

        .btn-custom {
        background-color: #C6AC8E; /* Warna utama */
        border: none;
        color: #fff;
        font-weight: bold;
        border-radius: 8px;
        padding: 10px 20px;
        transition: background-color 0.3s ease;
    }

    .btn-custom:hover {
        background-color: #A68970; /* Warna lebih gelap saat hover */
    }

    .btn-outline-secondary {
        border-color: #C6AC8E;
        color: #C6AC8E;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: bold;
        transition: color 0.3s ease, border-color 0.3s ease;
    }

    .btn-outline-secondary:hover {
        color: #A68970;
        border-color: #A68970;
    }

        .cart-item-actions a {
            padding: 6px 12px;
            border-radius: 8px;
            background-color: #dc3545;
            color: white;
            font-size: 0.875rem;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .cart-item-actions a:hover {
            background-color: #c82333;
        }

        .empty-cart-message {
            text-align: center;
            font-size: 1.25rem;
            color: #555;
        }

        .empty-cart-message a {
            color: #007bff;
            text-decoration: underline;
        }

        .footer-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .cart-container {
                padding: 20px;
            }

            .cart-img {
                width: 60px;
                height: 60px;
            }

            h1 {
                font-size: 2rem;
            }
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

    <div class="container my-5 cart-container">
        <h1>Keranjang Belanja</h1>

        <?php if (count($cartItems) > 0): ?>
            <table class="table table-striped">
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
                            <td class="cart-item-actions">
                                <a href="delete_cart_item.php?id=<?= htmlspecialchars($item['cart_id']) ?>" onclick="return confirm('Hapus item dari keranjang?')">Hapus</a>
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

            <div class="footer-buttons">
                <a href="checkout.php" class="btn-custom">Pesan sekarang</a>
                <a href="products.php" class=" btn btn-outline-secondary">Lanjut Belanja</a>
            </div>

        <?php else: ?>
            <p class="empty-cart-message">Keranjang Anda kosong. <a href="products.php">Belanja sekarang!</a></p>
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
