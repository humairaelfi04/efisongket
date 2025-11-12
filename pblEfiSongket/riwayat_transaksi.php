<?php

session_start();
include 'koneksi.php'; // Pastikan koneksi.php ada dan benar

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle transaction deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Pastikan ID transaksi valid
    if (is_numeric($delete_id)) {
        // Hapus transaksi dari tabel orders, bukan transactions
        $delete_query = "DELETE FROM orders WHERE id = ? AND user_id = ?";
        $stmt = $db->prepare($delete_query);
        $stmt->bind_param("ii", $delete_id, $user_id);

        // Eksekusi query delete
        if ($stmt->execute()) {
            // Redirect dengan pesan sukses
            header("Location: riwayat_transaksi.php?message=Order deleted successfully");
            exit();
        } else {
            // Jika gagal, redirect dengan pesan error
            header("Location: riwayat_transaksi.php?error=Failed to delete order");
            exit();
        }
    } else {
        // Jika ID tidak valid, redirect dengan pesan error
        header("Location: riwayat_transaksi.php?error=Invalid order ID");
        exit();
    }
}

// Ambil riwayat transaksi pengguna dari tabel orders
$query = "
    SELECT o.id, o.image_bukti, o.total_price, o.payment_method, o.status, o.created_at
    FROM orders o
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC"; // Menampilkan transaksi terbaru pertama

$stmt = $db->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        /* Global Styles */
        body {
            background-color: #f7f8fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        h1 {
            color: #C6AC8E;
            font-weight: bold;
            text-align: center;
            margin-top: 50px;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        .transaction-status {
            font-weight: bold;
        }

        .badge-custom {
            padding: 8px 14px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
        }

        .badge-pending {
            background-color: #f39c12;
            color: white;
        }

        .badge-paid {
            background-color: #C6AC8E;
            color: white;
        }

        .badge-cancelled {
            background-color: #6c757d;
            color: white;
        }

        .alert-custom {
            font-size: 16px;
            text-align: center;
            font-weight: bold;
            margin-top: 20px;
        }

        .table {
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            overflow: hidden;
            margin-top: 40px;
            background-color: #fff;
            transition: box-shadow 0.3s ease;
        }

        .table:hover {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }

        .table td, .table th {
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
            transition: background-color 0.3s ease;
        }

        .btn-custom {
            background-color: #C6AC8E;
            color: white;
            border-radius: 30px;
            padding: 8px 15px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-custom:hover {
            background-color: #A9856E;
        }

        .btn-danger, .btn-primary {
            border-radius: 30px;
        }

        .img-fluid {
            border-radius: 10px;
            cursor: pointer;
            max-width: 120px;
            transition: transform 0.3s ease-in-out;
        }

        .img-fluid:hover {
            transform: scale(1.1);
        }

        .text-center {
            font-weight: bold;
            margin-top: 30px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        /* Modal Image Styles */
        .modal-body img {
            width: 100%;
            border-radius: 12px;
            max-height: 500px;
            object-fit: contain;
        }

        /* Back Button Styles */
        .btn-warning {
            background-color: #C6AC8E;
            color: white;
            font-size: 18px;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: background-color 0.3s ease;
        }

        .btn-warning:hover {
            background-color: #A9856E;
        }

    </style>
</head>
<body>
    <div class="container my-5">
        <h1>Riwayat Pesanan Anda</h1>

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

        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Gambar Bukti Pembayaran</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $order['id']; ?></td>
                            <td>
                                <!-- Gambar bukti pembayaran dengan modal -->
                                <img src="uploads/payment_proofs/<?= $order['image_bukti']; ?>" alt="Bukti Transaksi" class="img-fluid" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-image="uploads/payment_proofs/<?= $order['image_bukti']; ?>">
                            </td>
                            <td>Rp <?= number_format($order['total_price'], 2, ',', '.'); ?></td>
                            <td><?= $order['payment_method'] == 'transfer' ? 'Transfer' : 'Transfer'; ?></td>
                            <td>
                                <span class="badge badge-custom <?= $order['status'] == 'pending' ? 'badge-pending' : ($order['status'] == 'paid' ? 'badge-paid' : 'badge-cancelled'); ?>">
                                    <?= ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?= date('d-m-Y', strtotime($order['created_at'])); ?></td>
                            <td class="action-buttons text-center">
    <div class="d-flex justify-content-center gap-3">
        <a href="detail_riwayat.php?order_id=<?= $order['id']; ?>" class="btn btn-primary btn-sm">
            <i class="fa fa-info-circle"></i> Lihat Detail
        </a>
        <a href="riwayat_transaksi.php?delete_id=<?= $order['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');">
            <i class="fa fa-trash"></i> Hapus
        </a>
    </div>
</td>

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info alert-custom" role="alert">
                Anda belum memiliki riwayat pesanan.
            </div>
        <?php endif; ?>

        <!-- Tombol Kembali ke Beranda -->
        <div class="text-center">
            <a href="index.php" class="btn btn-warning btn-lg">Kembali ke Beranda</a>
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
