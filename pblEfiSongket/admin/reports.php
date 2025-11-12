<?php
include 'db.php';

// Mendapatkan bulan dan tahun dari parameter GET
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query untuk mendapatkan laporan penjualan
$sql = "SELECT * FROM orders WHERE MONTH(order_date) = :bulan AND YEAR(order_date) = :tahun";
$stmt = $pdo->prepare($sql);
$stmt->execute(['bulan' => $bulan, 'tahun' => $tahun]);

$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Query untuk menghitung total pendapatan
$totalPendapatanSql = "SELECT SUM(total_price) as total_pendapatan FROM orders WHERE MONTH(order_date) = :bulan AND YEAR(order_date) = :tahun";
$totalPendapatanStmt = $pdo->prepare($totalPendapatanSql);
$totalPendapatanStmt->execute(['bulan' => $bulan, 'tahun' => $tahun]);
$totalPendapatan = $totalPendapatanStmt->fetch(PDO::FETCH_ASSOC)['total_pendapatan'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan Bulanan</title>
    <!-- Link ke file CSS Bootstrap -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F8F4E1;
        }
        .container {
            margin-top: 30px;
        }
        .table thead th {
            background-color: #8D6E63;
            color: #fff;
        }
        .btn-primary {
            background-color: #8D6E63;
            border-color: #46b8da;
        }
        .btn-primary:hover {
            background-color:#8D6E63;
            border-color: #269abc;
        }
        .card {
            margin-top: 20px;
        }
        .card-header {
            background-color: #8D6E63;
            color: #fff;
        }
        .form-row {
            margin-bottom: 10px;
        }
        .form-control {
            height: 40px;
        }
        .download-btn {
            margin-top: 10px;
        }
        .back-btn {
            background-color: #8D6E63;
            color: #fff;
            border-color: #8D6E63;
        }
        .back-btn:hover {
            background-color: #6D4C41;
            border-color: #5d4037;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="text-center mb-4">Laporan Penjualan Bulan <?php echo $bulan . '/' . $tahun; ?></h1>

    <!-- Menampilkan Total Pendapatan -->
    <h2 class="text-center">Total Pendapatan: <?php echo number_format($totalPendapatan, 2); ?></h2>

    <!-- Card untuk form filter bulan dan tahun -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Filter Laporan</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="" class="mb-4">
                <div class="form-row">
                    <div class="col-md-4">
                        <label for="bulan">Bulan:</label>
                        <select name="bulan" id="bulan" class="form-control">
                            <?php
                            for ($i = 1; $i <= 12; $i++) {
                                $selected = ($i == $bulan) ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="tahun">Tahun:</label>
                        <select name="tahun" id="tahun" class="form-control">
                            <?php
                            $currentYear = date('Y');
                            for ($i = $currentYear - 5; $i <= $currentYear; $i++) {
 $selected = ($i == $tahun) ? 'selected' : '';
                                echo "<option value='$i' $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4 align-self-end">
                        <button type="submit" class="btn btn-primary btn-block">Tampilkan Laporan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Card untuk menampilkan tabel laporan penjualan -->
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Daftar Penjualan</h4>
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Tanggal Order</th>
                        
                        <th>Status</th>
                        <th>Total Harga</th>
                        <th>Metode Pembayaran</th>
                        <th>Alamat</th>
                        <th>Dibuat Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($sales) > 0): ?>
                        <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td><?php echo $sale['id']; ?></td>
                                <td><?php echo $sale['user_id']; ?></td>
                                <td><?php echo $sale['order_date']; ?></td>
                                
                                <td><?php echo $sale['status']; ?></td>
                                <td><?php echo number_format($sale['total_price'], 2); ?></td>
                                <td><?php echo $sale['payment_method']; ?></td>
                                <td><?php echo $sale['address']; ?></td>
                                <td><?php echo $sale['created_at']; ?></td>
                                <td><a href="download_pdf.php?bulan=<?php echo $bulan; ?>&tahun=<?php echo $tahun; ?>" class="btn btn-primary btn-sm download-btn">Download PDF</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data penjualan untuk bulan ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tombol Kembali -->
    <div class="mt-4 text-center">
        <a href="index.php">
        <button class="btn back-btn" onclick="history.back()">Kembali</button>
        </a>
        
    </div>

</div>

<!-- Link ke file JS Bootstrap -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>