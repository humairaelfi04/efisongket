<?php
require('fpdf/fpdf.php');
include('koneksi.php');

class PDF extends FPDF
{
    // Header halaman
    function Header()
    {
        // Logo di tengah halaman
        $this->Image('images/Logo_Politeknik_Negeri_padang.png', 85, 6, 30); // Menyesuaikan posisi logo
        // Mengatur font Arial Bold 15
        $this->SetFont('Arial', 'B', 15);
        // Pindah ke baris berikutnya
        $this->Ln(30); // Memberi jarak yang lebih lebar setelah logo
        // Menambahkan judul di tengah halaman
        $this->Cell(0, 10, 'Politeknik Negeri Padang', 0, 1, 'C');
        // Garis horizontal setelah judul
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        // Line break
        $this->Ln(10);
    }

    // Footer halaman
    function Footer()
    {
        // Posisi di 1.5 cm dari bawah
        $this->SetY(-15);
        // Mengatur font Arial Italic 8
        $this->SetFont('Arial', 'I', 8);
        // Menampilkan nomor halaman
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Instansiasi objek PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times', 'B', 12);

// Inisialisasi variabel $no
$no = 1;

// Judul tabel dengan lebih rapat
$pdf->Cell(10, 7, 'No', 1, 0, 'C');
$pdf->Cell(50, 7, 'Nama', 1, 0, 'C');
$pdf->Cell(70, 7, 'Alamat', 1, 0, 'C');
$pdf->Cell(50, 7, 'Email', 1, 1, 'C');

// Query untuk mengambil data orders yang sudah dikonfirmasi
$query = mysqli_query($db, "SELECT * FROM orders WHERE status = 'confirm'");

while ($data = mysqli_fetch_array($query)) {
    // Menampilkan data dalam tabel
    $pdf->Cell(10, 7, $no++, 1, 0, 'C');
    $pdf->Cell(50, 7, $data['nama'], 1, 0, 'C');
    $pdf->Cell(70, 7, $data['alamat'], 1, 0, 'C');
    $pdf->Cell(50, 7, $data['email'], 1, 1, 'C');
}

// Output PDF
$pdf->Output();
?>
