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

// Ambil data dari tabel orders dengan status 'confirm' saja
$stmt = $pdo->prepare("SELECT o.id, o.user_id, o.payment_method, o.address, o.image_bukti, o.status, o.created_at, u.fullname 
                       FROM orders o
                       JOIN users u ON o.user_id = u.id
                       WHERE o.status = 'confirm'");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7; /* Light gray background */
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 1200px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .table-striped tbody tr:nth-child(odd) {
            background-color: #f1f1f1; /* Light neutral for odd rows */
        }
        .table th {
            background-color: #8D6E63; /* Brown color */
            color: white; /* White text for contrast */
        }
        .table-bordered {
            border: 1px solid #d1d1d1; /* Light gray border */
        }
        .btn-primary {
            background-color: #8D6E63; /* Brown color */
            border: none;
        }
        .btn-primary:hover {
            background-color: #6D4C41; /* Slightly lighter brown on hover */
        }
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #8D6E63; /* Brown header */
            color: white;
            font-size: 1.25rem;
        }
        .card-body {
            padding: 20px;
        }
        .img-thumbnail {
            border-radius: 8px;
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <!-- Card untuk laporan transaksi -->
        <div class="card">
            <div class="card-header">
                <h3>Laporan Transaksi</h3>
            </div>
            <div class="card-body">
                <!-- Tabel transaksi -->
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Nama</th>
                            <th>Jenis Pembayaran</th>
                            <th>Alamat</th>
                            <th>Bukti Pembayaran</th>
                            <th>Status</th>
                            <th>Created At</th>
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
                                        <img src="../uploads/payment_proofs/<?= htmlspecialchars($order['image_bukti']) ?>" alt="Proof" class="img-thumbnail">
                                    <?php else: ?>
                                        No Proof Available
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($order['status']) ?></td>
                                <td><?= htmlspecialchars($order['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Kembali ke Home -->
                <a href="index.php" class="btn btn-primary">Back to Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
