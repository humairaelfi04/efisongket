<?php
// Start session jika belum dimulai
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

// Handle aksi update status (confirm, delete, pending)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['order_id'])) {
        $orderId = $_POST['order_id'];
        $action = $_POST['action'];

        // Validasi aksi
        if (!in_array($action, ['confirm', 'delete', 'pending'])) {
            $_SESSION['message'] = "Invalid action provided!";
            header("Location: index.php?p=manage_transactions");
            exit;
        }

        // Check if the order ID exists in the orders table
        $stmt = $pdo->prepare("SELECT id, user_id, payment_method, total_price, address, image_bukti FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            if ($action === 'delete') {
                try {
                    // Hapus order dari tabel orders
                    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
                    $stmt->execute([$orderId]);

                    // Hapus data terkait di tabel order_items
                    $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
                    $stmt->execute([$orderId]);

                    $_SESSION['message'] = "Order has been successfully deleted!";
                } catch (PDOException $e) {
                    $_SESSION['message'] = "Failed to delete order: " . $e->getMessage();
                }
            } else {
                // Update status di tabel orders
                try {
                    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
                    $stmt->execute([$action, $orderId]);

                    $_SESSION['message'] = "Order status has been successfully updated!";
                } catch (PDOException $e) {
                    $_SESSION['message'] = "Failed to update order status: " . $e->getMessage();
                }
            }
        } else {
            $_SESSION['message'] = "Order ID not found!";
        }
    }

    // Redirect back to manage transactions page
    header("Location: index.php?p=manage_transactions");
    exit;
}

// Ambil data orders dengan filter, pencarian, pengurutan, dan pagination
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil parameter pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';

// Query dasar
$query = "SELECT o.id, o.user_id, o.payment_method, o.address, o.image_bukti, o.status, o.created_at, u.fullname 
          FROM orders o
          JOIN users u ON o.user_id = u.id WHERE 1=1";

// Tambahkan filter status
if (!empty($statusFilter)) {
    $query .= " AND o.status = :status";
}

// Tambahkan pencarian
if (!empty($search)) {
    $query .= " AND (u.fullname LIKE :search OR o.id LIKE :search)";
}

// Tambahkan pengurutan
$query .= " ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($query);

// Bind parameter
if (!empty($statusFilter)) {
    $stmt->bindValue(':status', $statusFilter, PDO::PARAM_STR);
}
if (!empty($search)) {
    $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung total data untuk pagination
$totalQuery = "SELECT COUNT(*) FROM orders o JOIN users u ON o.user_id = u.id WHERE 1=1";
if (!empty($statusFilter)) {
    $totalQuery .= " AND o.status = :status";
}
if (!empty($search)) {
    $totalQuery .= " AND (u.fullname LIKE :search OR o.id LIKE :search)";
}
$totalStmt = $pdo->prepare($totalQuery);
if (!empty($statusFilter)) {
    $totalStmt->bindValue(':status', $statusFilter, PDO::PARAM_STR);
}
if (!empty($search)) {
    $totalStmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
}
$totalStmt->execute();
$totalRows = $totalStmt->fetchColumn();
$totalPages = ceil($totalRows / $limit);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F8F4E1; /* Warna latar belakang coklat muda */
            color: #4E342E; /* Warna teks coklat gelap */
        }

        .container {
            margin-top: 30px;
        }

        .btn-primary {
            background-color: #6D4C41; /* Warna coklat untuk tombol */
            border-color: #6D4C41;
        }

        .btn-primary:hover {
            background-color: #8D6E63; /* Hover effect untuk tombol */
            border-color: #8D6E63;
        }

        .modal-content {
            border-radius: 10px;
        }

        .modal-header {
            background-color: #6D4C41;
            color: white;
        }

        .modal-footer {
            background-color: #F8F4E1;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #F1E0D6; /* Warna baris ganjil */
        }

        .table-bordered {
            border: 2px solid #6D4C41; /* Border coklat untuk tabel */
        }

        .table-bordered th, .table-bordered td {
            border: 1px solid #6D4C41;
        }

        .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .image-preview {
            width: 100%;
            height: auto;
            display: none;
        }

        .image-preview img {
            width: 100%;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h1 class="mb-4">Manage Transactions</h1>

        <!-- Tampilkan pesan -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message']; ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <!-- Tabel orders -->
        <table class="table table-striped table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Nama</th>
                    <th>Jenis Pembayaran</th>
                    <th>Alamat</th>
                    <th>Bukti Pembayaran</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['id']) ?></td>
                        <td><?= htmlspecialchars($order['fullname']) ?></td>
                        <td><?= htmlspecialchars($order['payment_method']) ?></td>
                        <td><?= htmlspecialchars($order['address']) ?></td>
                        <td>
                            <?php if (!empty($order['image_bukti'])): ?>
                                <img src="../uploads/payment_proofs/<?= htmlspecialchars($order['image_bukti']); ?>"
                                     alt="Bukti Transaksi" class="img-fluid" style="max-width: 100px; height: auto;">
                            <?php else: ?>
                                No Proof Available
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($order['status']) ?></td>
                        <td><?= htmlspecialchars($order['created_at']) ?></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
                                <input type="hidden" name="action" value="confirm">
                                <button type="submit" class="btn btn-success btn-sm">Confirm</button>
                            </form>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
                                <input type="hidden" name="action" value="pending">
                                <button type="submit" class="btn btn-warning btn-sm">Pending</button>
                            </form>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this order?')">
                                <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                            <a href="detail_transactions.php?order_id=<?= htmlspecialchars($order['id']) ?>"
                               class="btn btn-info btn-sm">Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <a class="page-link"
                           href="?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>&status=<?= htmlspecialchars($statusFilter) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

    </div>
</body>

</html>
