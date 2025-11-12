<?php
session_start();
include 'koneksi.php'; // Pastikan koneksi.php ada dan benar

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil ID pesanan dari query string
if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Pastikan ID pesanan valid
    if (is_numeric($order_id)) {
        // Ambil detail pesanan berdasarkan ID pesanan
        $query = "
            SELECT o.id, o.image_bukti, o.total_price, o.payment_method, o.status, o.created_at, o.address, o.payment_method
            FROM orders o
            WHERE o.id = ? AND o.user_id = ?";
        
        $stmt = $db->prepare($query);
        $stmt->bind_param("ii", $order_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Jika pesanan ditemukan
        if ($result->num_rows > 0) {
            $order = $result->fetch_assoc();
        } else {
            // Jika pesanan tidak ditemukan
            header("Location: riwayat_transaksi.php?error=Order not found");
            exit();
        }
    } else {
        // Jika ID pesanan tidak valid
        header("Location: riwayat_transaksi.php?error=Invalid order ID");
        exit();
    }
} else {
    // Jika ID pesanan tidak ada di URL
    header("Location: riwayat_transaksi.php?error=Order ID is required");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }

        .container {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: bold;
            color: #333;
        }

        .table {
            margin-top: 20px;
        }

        .badge-custom {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .badge-pending {
            background-color: #f39c12;
            color: white;
        }

        .badge-paid {
            background-color: #28a745;
            color: white;
        }

        .badge-cancelled {
            background-color: #dc3545;
            color: white;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            cursor: pointer;
        }

        .img-thumbnail {
            max-width: 300px;
            height: auto;
            margin-bottom: 15px;
            border-radius: 8px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-custom {
            background-color: #C6AC8E;
            color: white;
        }

        .btn-custom:hover {
            background-color: #A68970;
        }

        .btn-lg {
            padding: 10px 30px;
            border-radius: 30px;
        }

        .text-center {
            font-weight: 600;
        }

        .alert-custom {
            font-size: 16px;
            text-align: center;
        }

        .modal-content {
            max-width: 100%;
            background-color: #fff;
            padding: 15px;
        }
    </style>
</head>
<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Detail Pesanan</h1>

        <!-- Status Messages -->
        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success alert-custom" role="alert">
                <?= $_GET['message']; ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-custom" role="alert">
                <?= $_GET['error']; ?>
            </div>
        <?php endif; ?>

        <!-- Display Order Details -->
        <?php if (isset($order)): ?>
            <div class="row">
                <div class="col-md-6">
                    <h3>Informasi Pesanan</h3>
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>ID Pesanan</th>
                            <td><?= $order['id']; ?></td>
                        </tr>
                        <tr>
                            <th>Total Pembayaran</th>
                            <td>Rp <?= number_format($order['total_price'], 2, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <th>Metode Pembayaran</th>
                            <td><?= $order['payment_method'] == 'transfer' ? 'Transfer' : 'Transfer'; ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge badge-custom <?= $order['status'] == 'pending' ? 'badge-pending' : ($order['status'] == 'paid' ? 'badge-paid' : 'badge-cancelled'); ?>">
                                    <?= ucfirst($order['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td><?= nl2br($order['address']); ?></td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td><?= date('d-m-Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h3>Bukti Pembayaran</h3>
                    <!-- Thumbnail image that opens a modal -->
                    <img src="uploads/payment_proofs/<?= $order['image_bukti']; ?>" alt="Bukti Pembayaran" class="img-thumbnail" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-image="uploads/payment_proofs/<?= $order['image_bukti']; ?>">
                </div>
            </div>
        <?php endif; ?>

        <!-- Tombol Kembali ke Riwayat Pesanan -->
        <div class="text-center mt-4">
            <a href="riwayat_transaksi.php" class="btn btn-custom btn-lg">Kembali ke Riwayat Pesanan</a>
        </div>
    </div>

    <!-- Modal Gambar -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Gambar Bukti Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="" alt="Bukti Pembayaran" id="modalImage" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies (Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>

    <script>
        // JavaScript to update the modal image source
        const imageModal = document.getElementById('imageModal');
        imageModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Element yang diklik (gambar)
            const imageUrl = button.getAttribute('data-bs-image');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageUrl;
        });
    </script>
</body>
</html>