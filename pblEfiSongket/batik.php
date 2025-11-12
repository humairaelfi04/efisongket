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

// Ambil ID kategori "Bordir" secara otomatis dari database
$bordir_category_id = 0; // Default jika tidak ada kategori
$category_query = "SELECT id FROM categories WHERE name = 'Batik' LIMIT 1";
$category_result = $conn->query($category_query);

if ($category_result && $row = $category_result->fetch_assoc()) {
    $bordir_category_id = intval($row['id']);
}

// Ambil category_id dari URL (default: kategori Bordir)
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : $bordir_category_id;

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
    <title>Bordir Collection</title>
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

        .btn-custom {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <!--navbar-->
    <div class="container py-4">
        <h1 class="category-header">Batik Collection</h1>

        <!-- Dropdown Filter -->
        <div class="mb-5">
            <form method="GET" action="bordir.php" class="d-flex">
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
                    <div class="col-md-3">
                        <div class="card product-card mb-5">
                            <img src="admin/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top"
                                alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text">Price: Rp<?php echo number_format($row['price'], 0, ',', '.'); ?></p>
                                <a href="detail_barang.php?id=<?php echo $row['id']; ?>" class="btn btn-custom" style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">View
                                    Details</a>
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
