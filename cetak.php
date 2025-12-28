<?php
// Identitas
// NIM: a12.2024.07289
// NAMA: Zyda Azka Hafiyan

require('fpdf/fpdf.php');
include 'koneksi.php';

class PDF extends FPDF
{
 
    function Header()
    {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'LAPORAN DATA MAHASISWA',0,1,'C');
        $this->SetFont('Arial','B',12);
        $this->Cell(0,10,'UNIVERSITAS DIAN NUSWANTORO',0,1,'C');
        $this->Line(10, 30, 200, 30);
        $this->Ln(10); 
    }

    // Fungsi Footer (Nomor Halaman)
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// === MEMULAI MEMBUAT PDF ===
$pdf = new PDF();
$pdf->AliasNbPages(); 
$pdf->AddPage();      

$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");

$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(230, 230, 230); 

// --- HEADER TABEL ---
$pdf->Cell(10, 10, 'NO', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'NIM', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'NAMA', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'KOTA', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'STATUS', 1, 0, 'C', true);
$pdf->Cell(50, 10, 'EMAIL', 1, 1, 'C', true);


$pdf->SetFont('Arial','',10); 

$no = 1;
while($row = mysqli_fetch_array($data)){

    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(25, 8, $row['nim'], 1, 0, 'C');
    $pdf->Cell(45, 8, $row['nama'], 1, 0, 'L');
    $pdf->Cell(30, 8, $row['kota'], 1, 0, 'L');
    

    $status = ($row['statusKeluarga'] == 'K') ? 'Kawin' : 'Belum Kawin';
    $pdf->Cell(30, 8, $status, 1, 0, 'C');
    
    $pdf->Cell(50, 8, $row['email'], 1, 1, 'L');
}


$pdf->Output();
?>