<?php
// Konfigurasi database
$host = 'localhost';
$dbname = 'efisongket'; // Ganti dengan nama database Anda
$username = 'root'; // Ganti dengan username database Anda
$password = ''; // Ganti dengan password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Ambil semua produk dari tabel products
$stmt = $pdo->query("SELECT id, name, description, price, stock, image FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400&family=Dancing+Script:wght@500&display=swap" rel="stylesheet">
    <style>
        .product-card {
            max-width: 300px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }

        .product-card img {
            object-fit: cover;
            height: 200px;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            text-transform: capitalize;
        }

        .card-text {
            color: #6c757d;
        }

        <style>
    .btn-custome {
        background-color: #C6AC8E; /* Warna utama */
        border: none;
        color: #fff;
        font-weight: bold;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }

    .btn-custom:hover {
        background-color: #A68970; /* Warna lebih gelap saat hover */
    }
</style>


        <style>
        body {
            font-family: Arial, sans-serif;
        }
        .contact-section {
            background-color: #f5f5f5;
       
            padding: 20px;
            margin-top: 20px;
        }
        .section-title {
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .icon-text {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .icon-text i {
            font-size: 20px;
            margin-right: 10px;
            color: #6c757d;
        }
        .social-icons a {
            font-size: 20px;
            margin: 0 5px;
            color: #333;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #6c757d;
        }
        .map-image {
            max-width: 100%;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .contact-section {
            background-color: #fff;
         
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .section-title {
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .icon-text {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px; /* Menambahkan jarak antar ikon dan teks */
        }
        .icon-text i {
            font-size: 20px;
            color: #C6AC8E /* warna icon contact info */
        }
        .icon-text p {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .social-icons {
            display: flex;
            justify-content: center; /* Memastikan ikon rata tengah */
            gap: 15px; /* Memberi jarak antar ikon */
        }
        .social-icons a {
            font-size: 24px;
            color: #C6AC8E;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #007bff;
        }
        .contact-map iframe {
            width: 100%;
            height: 200px; /* Atur tinggi iframe */
            border: none;
            border-radius: 5px;
        }
    </style>
    </style>
</head>

<body>
    <!-- Navbar -->
    <?php include 'nav.php'; ?>

    <div class="container py-5">
    <h1 class="category-header">Our Products</h1>

    <div class="row g-4 justify-content-center">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 d-flex justify-content-center">
                    <div class="card product-card mb-5">
                        <img src="admin/uploads/<?= htmlspecialchars($product['image'] ?: 'default.png') ?>"
                            class="card-img-top" alt="<?= htmlspecialchars($product['name'] ?: 'Default Image') ?>">
                        <div class="card-body">
                            <h5 class="card-title text-center"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-center"><strong>Price: </strong>Rp<?= number_format($product['price'], 2, ',', '.') ?></p>
                            <p class="card-text text-center"><strong>Stock: </strong><?= htmlspecialchars($product['stock']) ?></p>
                            <div class="d-flex justify-content-center">
                                <a href="detail_barang.php?id=<?= htmlspecialchars($product['id']) ?>" class="btn btn-custom" style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <div class="alert alert-warning" role="alert">
                    No products available
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>


    <?php include('footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
