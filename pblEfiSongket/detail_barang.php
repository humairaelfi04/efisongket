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

// Ambil detail produk berdasarkan ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    header("Location: products.php");
    exit;
}

// Proses tambah ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil ID produk dan kuantitas
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    
    // Gunakan session untuk mendapatkan user_id (jika ada sistem login)
    session_start();
    $user_id = $_SESSION['user_id']; // Pastikan pengguna sudah login

    // Periksa apakah produk sudah ada di keranjang
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE product_id = ? AND user_id = ?");
    $stmt->execute([$product_id, $user_id]);
    $cart_item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cart_item) {
        // Jika produk sudah ada, update kuantitas
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE product_id = ? AND user_id = ?");
        $stmt->execute([$quantity, $product_id, $user_id]);
    } else {
        // Jika produk belum ada, tambahkan ke keranjang
        $stmt = $pdo->prepare("INSERT INTO cart (product_id, user_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$product_id, $user_id, $quantity]);
    }

    // Redirect ke halaman keranjang
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Custom Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7;
        }

        .product-image {
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            object-fit: cover;
            max-height: 450px;
        }

        .product-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .price {
            color: #e63946;
            font-weight: 700;
            font-size: 1.75rem;
            margin-top: 20px;
        }

        .btn-warning {
            background-color: #C6AC8E;
            border: none;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }

        </style>
       
       <style>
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
</style>

<style>
        .product-details-header {
            color: #333;
            font-size: 2.2rem;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        .product-description {
            color: #555;
            line-height: 1.6;
        }

        .product-card .form-label {
            font-weight: bold;
            color: #333;
        }

        .product-card input[type="number"] {
            border-radius: 8px;
            padding: 10px;
        }

        .product-card .d-flex {
            gap: 15px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .product-image {
                max-height: 350px;
            }

            .product-card {
                padding: 20px;
            }

            .price {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<?php include 'nav.php'; ?>

<div class="container my-5">
    <div class="row align-items-center">
        <!-- Left Column: Product Image -->
        <div class="col-md-6">
            <img src="admin/uploads/<?= htmlspecialchars($product['image'] ?: 'default.png') ?>" 
                 class="img-fluid product-image" 
                 alt="<?= htmlspecialchars($product['name'] ?: 'Default Image') ?>">
        </div>
        
        <!-- Right Column: Product Info -->
        <div class="col-md-6">
            <div class="product-card">
                <h2 class="product-details-header"><?= htmlspecialchars($product['name']) ?></h2>
                <p class="product-description"><strong>Description:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>
                
                <p class="price">Rp<?= number_format($product['price'], 2, ',', '.') ?></p>
                <p><strong>Stock:</strong> <?= htmlspecialchars($product['stock']) ?> units available</p>
                
                <!-- Add to Cart Form -->
                <form method="POST">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" id="quantity" name="quantity" class="form-control" min="1" 
                               max="<?= htmlspecialchars($product['stock']) ?>" value="1" required>
                    </div>

                    <div class="d-flex align-items-center">
                        <button type="submit" class="btn btn-custom" style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Products
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
