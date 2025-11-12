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

// Ambil ID kategori "Salendang" secara otomatis dari database
$salendang_category_id = 0; // Default jika tidak ada kategori
$category_query = "SELECT id FROM categories WHERE name = 'Salendang' LIMIT 1";
$category_result = $conn->query($category_query);

if ($category_result && $row = $category_result->fetch_assoc()) {
    $salendang_category_id = intval($row['id']);
}

// Ambil category_id dari URL (default: kategori Salendang)
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : $salendang_category_id;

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
    <title>Salendang Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f9f6f2;
            font-family: 'Poppins', sans-serif;
        }

        .category-header {
            font-size: 2rem;
            font-weight: bold;
            color: #6b4226;
            text-align: center;
            margin-bottom: 30px;
        }

        .product-card {
            max-width: 300px;
            height: 400px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background: linear-gradient(135deg, #f8f1ea, #e8ded3);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .product-card img {
            object-fit: cover;
            height: 200px;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        .product-card .card-body {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 15px;
        }

        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            font-weight: bold;
            text-transform: capitalize;
            color: #6b4226;
            margin-bottom: 0.5rem;
        }

        .card-text {
            font-family: 'Cormorant Garamond', serif;
            color: #6c757d;
            margin-bottom: 0.5rem;
            height: 60px;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .btn-warning {
            font-family: 'Dancing Script', cursive;
            background-color: #ffc107;
            border: none;
            transition: background-color 0.3s ease;
            margin-top: auto;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .filter-form {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .filter-form select,
        .filter-form button {
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .alert {
            font-size: 1.2rem;
            font-weight: bold;
            background-color: #fdf1d6;
            color: #856404;
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <div class="container py-4">
        <h1 class="category-header">Salendang Collection</h1>

        <!-- Dropdown Filter -->
        <div class="filter-form">
            <form method="GET" action="salendang.php">
                <select name="category_id" class="form-select">
                    <option value="0">All Categories</option>
                    <?php while ($category = $categories_result->fetch_assoc()): ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo $category['id'] == $category_id ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <div class="row justify-content-center">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-3">
                        <div class="card product-card mb-5">
                            <img src="admin/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text">Price: Rp<?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                                <a href="detail_barang.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert text-center" role="alert">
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
