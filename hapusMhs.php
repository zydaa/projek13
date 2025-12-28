<?php
// Identitas
// NIM: a12.2024.07289
// NAMA: Zyda Azka Hafiyan

require "koneksi.php";

// Mengambil ID dari URL
$id = $_GET["kode"];

// Query hapus data
$sql = "DELETE FROM mhs WHERE id = '$id'";
mysqli_query($koneksi, $sql);

// Kembali ke halaman tampil
header("location:tampilDataMhs.php");
?>