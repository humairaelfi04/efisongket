<?php
session_start();
include 'koneksi.php';  // Ensure that 'koneksi.php' is in the same folder

// Ensure the database connection is successful
if ($db === null) {
    die("Koneksi database gagal!");
}

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user transactions from the database
$query = "
    SELECT * FROM transactions 
    WHERE user_id = ? 
    ORDER BY created_at DESC"; // Display the most recent transactions first
$stmt = $db->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Handle transaction deletion if 'delete_id' is set
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    // Start a transaction to ensure data consistency
    $db->begin_transaction();

    try {
        // Delete the transaction
        $delete_transaction_query = "DELETE FROM transactions WHERE id = ? AND user_id = ?";
        $stmt = $db->prepare($delete_transaction_query);
        $stmt->bind_param("ii", $delete_id, $user_id);
        $stmt->execute();

        // Commit the transaction if successful
        $db->commit();

        // Redirect with a success message
        header("Location: transaction_history.php?message=Transaction deleted successfully");
        exit();
    } catch (Exception $e) {
        // Rollback the transaction if an error occurs
        $db->rollback();
        header("Location: transaction_history.php?error=Failed to delete transaction");
        exit();
    }
}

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
        .transaction-card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }

        .transaction-card .card-body {
            padding: 20px;
        }

        .transaction-status {
            font-weight: bold;
        }

        .badge-custom {
            padding: 8px 12px;
            border-radius: 25px;
            font-size: 14px;
        }

        .badge-pending {
            background-color: #f39c12;
            color: #fff;
        }

        .badge-paid {
            background-color: #28a745;
            color: #fff;
        }

        .badge-cancelled {
            background-color: #dc3545;
            color: #fff;
        }

        .alert-custom {
            font-size: 16px;
            text-align: center;
        }

        .transaction-title {
            font-size: 18px;
            font-weight: bold;
        }

        .btn-custom {
            background-color: #6c757d;
            color: white;
        }

        .btn-custom:hover {
            background-color: #5a6268;
        }

        .transaction-image {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Riwayat Pesanan</h1>

        <!-- Message Status -->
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
            <div class="row">
                <?php while ($transaction = $result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card transaction-card">
                            <div class="card-body">
                                <h5 class="card-title transaction-title">Transaksi #<?= $transaction['id']; ?></h5>

                                <!-- Display Transaction Image -->
                                <?php if (!empty($transaction['image_path'])): ?>
                                    <img src="<?= $transaction['image_path']; ?>" alt="Transaction Image"
                                        class="transaction-image mb-3">
                                <?php endif; ?>

                                <p><strong>Total Pembayaran:</strong> Rp
                                    <?= number_format($transaction['total_price'], 2, ',', '.'); ?></p>
                                <p><strong>Metode Pembayaran:</strong>
                                    <?= $transaction['payment_method'] == 'transfer' ? 'Transfer' : 'COD'; ?></p>
                                <p class="transaction-status">
                                    <span
                                        class="badge badge-custom <?= $transaction['status'] == 'pending' ? 'badge-pending' : ($transaction['status'] == 'paid' ? 'badge-paid' : 'badge-cancelled'); ?>">
                                        <?= ucfirst($transaction['status']); ?>
                                    </span>
                                </p>
                                <p><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($transaction['created_at'])); ?></p>
                                <div class="d-flex">
                                    <a href="detail_transactions.php?transaction_id=<?= $transaction['id']; ?>"
                                        class="btn btn-primary btn-sm me-2 ">
                                        <i class="fa fa-info-circle"></i> Lihat Detail
                                    </a>
                                    <!-- Delete Transaction Button -->
                                    <a href="transaction_history.php?delete_id=<?= $transaction['id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info alert-custom" role="alert">
                Anda belum memiliki riwayat pesanan.
            </div>
        <?php endif; ?>

        <!-- Back to Home Button -->
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</body>

</html>
