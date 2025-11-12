<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "efisongket"; // Ganti dengan nama database Anda

$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil category_id dari URL (default: 0 untuk semua kategori)
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;


// Query data produk berdasarkan kategori
$sql = $category_id > 0
    ? "SELECT * FROM products WHERE category_id = ?"
    : "SELECT * FROM products";
$stmt = $conn->prepare($sql);

if ($category_id > 0) {
    $stmt->bind_param("i", $category_id);
}
$stmt->execute();
$result = $stmt->get_result();

// Query untuk mendapatkan semua kategori
$categories_query = "SELECT id, name FROM categories";
$categories_result = $conn->query($categories_query);

if (!$categories_result) {
    die("Query for categories failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Songket Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .btn-primary {
            background-color: #C6AC8E;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #C6AC8E;
        }

        .btn-custom {
    background-color: #C6AC8E;
    border: none;
    color: #fff;
    transition: background-color 0.3s ease;
}

.btn-custom:hover {
    background-color: #A68970; /* Warna lebih gelap untuk hover */
    color: #fff;
}

    </style>
</head>

<body>
    <?php include 'nav.php'; ?>

    <div class="container py-5">
        <h1 class="category-header">Songket Collection</h1>

        <!-- Dropdown Filter -->
        <div class="mb-5">
    <form method="GET" action="songket.php" class="d-flex">
        <select name="category_id" class="form-select me-2">
            <option value="0">All Categories</option>
            <?php while ($category = $categories_result->fetch_assoc()): ?>
                <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $category_id ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit" class="btn btn-custom" style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Filter</button>
    </form>
</div>


        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-3 d-flex justify-content-center">
                        <div class="card product-card mb-5">
                            <img src="admin/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top"
                                alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title text-center"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text text-center">Price: Rp<?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                                <div class="d-flex justify-content-center">
                                    <a href="detail_barang.php?id=<?php echo $row['id']; ?>" class="btn btn-custom" style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">View Details</a>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center" role="alert">
                        No products found for this category.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
// Tutup koneksi dan statement
if (isset($stmt) && is_object($stmt)) {
    $stmt->close();
}

if ($conn) {
    $conn->close();
}
?>
