<?php
session_start();
require 'config.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil user_id dari sesi
$userId = $_SESSION['user_id'];

// Ambil data keranjang pengguna dari database
$stmt = $pdo->prepare("
    SELECT c.id AS cart_id, p.id AS product_id, p.name, p.image, p.price, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Jika keranjang kosong, alihkan ke halaman produk
if (count($cartItems) == 0) {
    header("Location: products.php");
    exit;
}

// Proses checkout saat form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $paymentMethod = $_POST['payment_method'];
    $totalPrice = 0;

    // Validasi file gambar
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        $targetDir = "uploads/payment_proofs/";
        $targetFile = $targetDir . basename($imageName);

        // Pastikan direktori ada
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Validasi dan pindahkan file
        $allowedFileTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (in_array($_FILES['image']['type'], $allowedFileTypes) && move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            try {
                $pdo->beginTransaction();

                // Insert data pesanan
                $stmt = $pdo->prepare("
                    INSERT INTO orders (user_id, address, payment_method, total_price, status, image_bukti, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([$userId, $address, $paymentMethod, $totalPrice, 'pending', $imageName]);
                $orderId = $pdo->lastInsertId();

                // Insert data order details dan update stok produk
                foreach ($cartItems as $item) {
                    $subtotal = $item['price'] * $item['quantity'];
                    $totalPrice += $subtotal;

                    // Update stok produk
                    $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
                    $stmt->execute([$item['product_id']]);
                    $product = $stmt->fetch(PDO::FETCH_ASSOC);

                    // Pastikan stok cukup
                    if ($product['stock'] >= $item['quantity']) {
                        $newStock = $product['stock'] - $item['quantity'];
                        // Update stok di database
                        $updateStmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
                        $updateStmt->execute([$newStock, $item['product_id']]);
                    } else {
                        throw new Exception("Stok untuk produk " . $item['name'] . " tidak mencukupi.");
                    }

                    // Insert order details
                    $stmt = $pdo->prepare("
                        INSERT INTO order_details (order_id, product_id, quantity, subtotal) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $subtotal]);
                }

                // Update total_price di tabel orders
                $stmt = $pdo->prepare("UPDATE orders SET total_price = ? WHERE id = ?");
                $stmt->execute([$totalPrice, $orderId]);

                // Hapus semua item dari keranjang pengguna
                $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
                $stmt->execute([$userId]);

                // Commit transaksi
                $pdo->commit();

                // Redirect ke halaman konfirmasi
                header("Location: order_confirmation.php?order_id=$orderId");
                exit;
            } catch (Exception $e) {
                // Rollback jika terjadi kesalahan
                $pdo->rollBack();
                die("Terjadi kesalahan: " . $e->getMessage());
            }
        } else {
            $error = "File gambar tidak valid atau gagal diunggah.";
        }
    } else {
        $error = "Harap unggah bukti pembayaran.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cart-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
        }

        .payment-preview {
            max-width: 100%;
            max-height: 300px;
            object-fit: cover;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>

    <div class="container my-5">
        <h1 class="mb-4">Checkout</h1>

        <!-- Tampilkan error jika ada -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Tabel keranjang belanja -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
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
                        <td><img src="admin/uploads/<?= htmlspecialchars($item['image']) ?>" class="cart-img"
                                alt="<?= htmlspecialchars($item['name']) ?>"></td>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end">Total</td>
                    <td>Rp<?= number_format($totalPrice, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Form checkout -->
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="image" class="form-label">Bukti Pembayaran</label>
                <input type="file" id="image" name="image" class="form-control" required onchange="previewImage(event)">
                <img id="payment-preview" class="payment-preview" src="#" alt="Payment Proof" style="display:none;">
            </div>
            <div class="mb-3">
                <label for="address" class="form-label">Alamat Pengiriman</label>
                <textarea class="form-control" id="address" name="address" required></textarea>
            </div>
            <div>
            <label for="transfer">Rekening Tujuan: 0193013901931 (BANK BCA) - Yasnidar</label>
        </div>
            <div class="mb-3">
                <label for="payment_method" class="form-label">Metode Pembayaran</label>
                <select class="form-select" id="payment_method" name="payment_method" required>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Konfirmasi Pembelian</button>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const output = document.getElementById('payment-preview');
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function () {
                    output.src = reader.result;
                    output.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>