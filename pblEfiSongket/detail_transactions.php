<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "efisongket"; // Ganti dengan nama database Anda

$db = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($db->connect_error) {
    die("Koneksi gagal: " . $db->connect_error);
}

// Periksa apakah parameter 'id' ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID transaksi tidak ditemukan.");
}

// Ambil ID transaksi dari URL (misalnya: detail_transactions.php?id=12345)
$transaction_id = $_GET['id'];

// Query untuk mengambil data transaksi
$sql = "SELECT * FROM transactions WHERE id = ?";
$stmt = $db->prepare($sql);

// Periksa apakah query prepare berhasil
if ($stmt === false) {
    die("Error preparing statement: " . $db->error);
}

$stmt->bind_param("i", $transaction_id);
$stmt->execute();
$result = $stmt->get_result();

// Pastikan transaksi ditemukan
if ($result->num_rows === 0) {
    die("Transaksi tidak ditemukan.");
}

$transaction = $result->fetch_assoc();

// Query untuk mengambil rincian item transaksi
$sql_items = "SELECT * FROM transaction_items WHERE transaction_id = ?";
$stmt_items = $db->prepare($sql_items);

// Periksa apakah query prepare berhasil
if ($stmt_items === false) {
    die("Error preparing statement: " . $db->error);
}

$stmt_items->bind_param("i", $transaction_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Riwayat Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h2>Detail Riwayat Transaksi</h2>
        <div class="card mb-3">
            <div class="card-header">
                <h5>Transaksi #<?php echo htmlspecialchars($transaction['id']); ?></h5>
            </div>
            <div class="card-body">
                <p><strong>Tanggal Transaksi:</strong> <?php echo date('d F Y', strtotime($transaction['transaction_date'])); ?></p>
                <p><strong>Nama Pengguna:</strong> <?php echo htmlspecialchars($transaction['user_name']); ?></p>
                <p><strong>Status Pembayaran:</strong> <?php echo htmlspecialchars($transaction['payment_status']); ?></p>
                <p><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($transaction['payment_method']); ?></p>
                <p><strong>Total Pembayaran:</strong> Rp. <?php echo number_format($transaction['total_amount'], 0, ',', '.'); ?></p>
                
                <h5 class="mt-4">Rincian Item</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Nama Item</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($item = $items_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($item['item_name']) . "</td>";
                            echo "<td>Rp. " . number_format($item['price'], 0, ',', '.') . "</td>";
                            echo "<td>" . $item['quantity'] . "</td>";
                            echo "<td>Rp. " . number_format($item['price'] * $item['quantity'], 0, ',', '.') . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>

                <div class="mt-4">
                    <a href="transaction_history.php" class="btn btn-secondary">Kembali ke Riwayat Transaksi</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php
// Tutup koneksi
$db->close();
?>
