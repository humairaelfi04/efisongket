<?php
// Database connection
$host = 'localhost';
$dbname = 'efi'; // Replace with your database name
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Assuming you are tracking the user via session
session_start();
$user_id = 1; // Example user ID, replace with actual session user ID (e.g., $_SESSION['user_id'])

// Get cart items from the `keranjang` table
$stmt = $pdo->prepare("SELECT * FROM keranjang WHERE user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If no items are found, set $cart_items to an empty array
if ($cart_items === false) {
    $cart_items = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cart-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            transition: box-shadow 0.3s ease-in-out;
        }
        .cart-item:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .cart-item img {
            max-width: 150px;
            height: 150px;
            object-fit: cover;
        }
        .cart-item-details {
            padding-left: 20px;
        }
        .total-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #28a745;
        }
        .btn-checkout {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
        }
        .btn-checkout:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <h1 class="mb-4 text-center">Your Shopping Cart</h1>

    <!-- Check if cart is empty -->
    <?php if (count($cart_items) > 0): ?>
        <div class="row">
            <?php foreach ($cart_items as $item): ?>
                <div class="col-md-4">
                    <div class="cart-item d-flex align-items-center">
                        <!-- Product Image -->
                        <img src="img/<?= htmlspecialchars($item['product_image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($item['product_name']) ?>">
                        
                        <div class="cart-item-details">
                            <h5 class="cart-item-title"><?= htmlspecialchars($item['product_name']) ?></h5>
                            <p class="cart-item-description"><?= htmlspecialchars($item['product_description']) ?></p>
                            <p class="cart-item-price"><strong>Price:</strong> Rp<?= number_format($item['product_price'], 2, ',', '.') ?></p>
                            <p class="cart-item-quantity"><strong>Quantity:</strong> <?= htmlspecialchars($item['quantity']) ?></p>
                            <a href="remove_cart_item.php?id=<?= htmlspecialchars($item['id']) ?>" class="btn btn-danger">Remove</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Cart Total -->
        <div class="row mt-4">
            <div class="col-md-12 text-end">
                <?php
                // Calculate total price
                $total_price = 0;
                foreach ($cart_items as $item) {
                    $total_price += $item['product_price'] * $item['quantity'];
                }
                ?>
                <h3 class="total-price">Total: Rp<?= number_format($total_price, 2, ',', '.') ?></h3>
                <a href="checkout.php" class="btn btn-checkout">Proceed to Checkout</a>
            </div>
        </div>
    <?php else: ?>
        <div class="col-12 text-center">
            <p>Your cart is empty.</p>
            <a href="products.php" class="btn btn-primary">Browse Products</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
