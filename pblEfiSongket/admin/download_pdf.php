<?php
include 'db.php';
require_once('fpdf/fpdf.php'); // Include FPDF library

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

// Buat instance baru dari FPDF
$pdf = new FPDF();
$pdf->AddPage();

// Set judul
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Laporan Penjualan Bulan ' . $bulan . '/' . $tahun, 0, 1, 'C');

// Tampilkan total pendapatan
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, 'Total Pendapatan: ' . number_format($totalPendapatan, 2), 0, 1, 'C');

// Tampilkan tabel laporan penjualan
$pdf->SetFont('helvetica', 'B', 10);

// Kolom header
$pdf->Cell(20, 10, 'ID', 1, 0, 'C');
$pdf->Cell(30, 10, 'User ID', 1, 0, 'C');
$pdf->Cell(35, 10, 'Tanggal Order', 1, 0, 'C');
$pdf->Cell(30, 10, 'Status', 1, 0, 'C');
$pdf->Cell(30, 10, 'Total Harga', 1, 0, 'C');
$pdf->Cell(40, 10, 'Metode Pembayaran', 1, 1, 'C'); // Diperbesar ukuran kolom metode pembayaran

// Isi tabel laporan penjualan
$pdf->SetFont('helvetica', '', 10);
foreach ($sales as $sale) {
    $pdf->Cell(20, 10, $sale['id'], 1, 0, 'C');
    $pdf->Cell(30, 10, $sale['user_id'], 1, 0, 'C');
    $pdf->Cell(35, 10, $sale['order_date'], 1, 0, 'C');
    $pdf->Cell(30, 10, $sale['status'], 1, 0, 'C');
    $pdf->Cell(30, 10, number_format($sale['total_price'], 2), 1, 0, 'C');
    $pdf->Cell(40, 10, $sale['payment_method'], 1, 1, 'C'); // Diperbesar ukuran kolom metode pembayaran
}

// Output PDF
$pdf->Output('laporan_penjualan_' . $bulan . '_' . $tahun . '.pdf', 'D');
?>
