<?php
// Mulai sesi
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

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

// Hitung total produk
$stmt = $pdo->prepare("SELECT COUNT(*) AS total_products FROM products");
$stmt->execute();
$totalProducts = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

// Hitung total transaksi
$stmt = $pdo->prepare("SELECT COUNT(*) AS total_transactions FROM orders WHERE status = 'confirm'");
$stmt->execute();
$totalTransactions = $stmt->fetch(PDO::FETCH_ASSOC)['total_transactions'];

// Hitung total pendapatan
$stmt = $pdo->prepare("SELECT SUM(total_price) AS total_revenue FROM orders WHERE status = 'confirm'");
$stmt->execute();
$totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0; // Jika NULL, set ke 0
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Efi Songket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #F8F4E1; /* Warna latar belakang coklat muda */
            color: #4E342E; /* Warna teks coklat gelap */
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #6D4C41; /* Warna coklat medium */
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 10px;
            overflow-y: auto;
            color: white;
            transition: all 0.3s ease;
        }

        .sidebar a {
            text-decoration: none;
            color: white;
            font-size: 1rem;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            transition: background-color 0.3s, color 0.3s;
        }

        .sidebar a:hover {
            background-color: #4E342E; /* Warna coklat lebih gelap untuk hover */
        }

        .sidebar a.active {
            background-color: #8D6E63; /* Warna aktif lebih terang */
            color: black;
            font-weight: bold;
        }

        .sidebar i {
            font-size: 1.5rem;
        }

        .content {
            margin-left: 270px;
            padding: 20px;
        }

        .card {
            background-color: #FFF;
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .card i {
            font-size: 3rem;
            color: #6D4C41; /* Ikon berwarna coklat */
        }

        .chart-container {
            position: relative;
            margin: auto;
            height: 300px;
            width: 100%;
        }

        /* Responsif untuk mobile */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3 class="text-center">Admin Panel</h3>
        <hr>
        <?php
        $page = isset($_GET['p']) ? $_GET['p'] : 'dashboard';
        ?>
        <a href="index.php?p=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-house-door me-2"></i>Dashboard
        </a>
        <a href="index.php?p=manage_product" class="<?= $page == 'manage_product' ? 'active' : '' ?>">
            <i class="bi bi-box-seam me-2"></i>Manage Products
        </a>
        <a href="index.php?p=manage_transactions" class="<?= $page == 'manage_transactions' ? 'active' : '' ?>">
            <i class="bi bi-cash-stack me-2"></i>Manage Transactions
        </a>
        <a href="index.php?p=manage_order" class="<?= $page == 'manage_order' ? 'active' : '' ?>">
            <i class="bi bi-clipboard-data me-2"></i>Manage Orders
        </a>
        <a href="reports.php?p=reports" class="<?= $page == 'reports' ? 'active' : '' ?>">
            <i class="bi bi-graph-up-arrow me-2"></i>Reports
        </a>
        <a href="../index.php">
            <i class="bi bi-box-arrow-left me-2"></i>Logout
        </a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <?php
        switch ($page) {
            case 'dashboard':
                ?>
        <h2 class="mb-4">Dashboard</h2>
        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <a href="index.php?p=manage_product" class="text-decoration-none">
                    <div class="card p-4 text-center bg-light">
                        <i class="bi bi-box-seam display-4 text-brown"></i>
                        <h5 class="mt-3 text-dark">Total Products</h5>
                        <p class="text-muted"><?= htmlspecialchars($totalProducts) ?> Products</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="index.php?p=manage_transactions" class="text-decoration-none">
                    <div class="card p-4 text-center bg-light">
                        <i class="bi bi-cash-stack display-4 text-brown"></i>
                        <h5 class="mt-3 text-dark">Total Transactions</h5>
                        <p class="text-muted"><?= htmlspecialchars($totalTransactions) ?> Transactions</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="index.php?p=reports" class="text-decoration-none">
                    <div class="card p-4 text-center bg-light">
                        <i class="bi bi-graph-up-arrow display-4 text-brown"></i>
                        <h5 class="mt-3 text-dark">Monthly Revenue</h5>
                        <p class="text-muted">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></p>
                    </div>
                </a>
            </div>
        </div>
        <?php
                break;
            case 'manage_product':
                include 'manage_product.php';
                break;
            case 'manage_transactions':
                include 'manage_transactions.php';
                break;
            case 'manage_order':
                include 'manage_orders.php';
                break;
            case 'reports':
                include 'reports.php';
                break;
            default:
                echo "<p class='text-center'>Page not found.</p>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
