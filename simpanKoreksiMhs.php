<?php
// Identitas
// NIM: a12.2024.07289
// NAMA: Zyda Azka Hafiyan

require "koneksi.php";

$id = $_POST['id']; 
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$tempatlahir = $_POST['tempatlahir'];
$tanggallahir = $_POST['tanggallahir'];
$tgllahir = date("Y-m-d", strtotime($tanggallahir)); 
$jmlSaudara = $_POST['jmlSaudara'];
$alamat = $_POST['alamat'];
$kota = $_POST['kota'];
$jk = $_POST['jk'];
$statusKeluarga = $_POST['statusKeluarga'];
$hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
$email = $_POST['email'];
$password = $_POST['password'];

// Logika Update
if (!empty($password)) {
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    $sql = "UPDATE mhs SET 
            nim='$nim', 
            nama='$nama', 
            tempatlahir='$tempatlahir', 
            tanggallahir='$tgllahir', 
            jmlSaudara='$jmlSaudara', 
            alamat='$alamat', 
            kota='$kota', 
            jenisKelamin='$jk', 
            statusKeluarga='$statusKeluarga', 
            hobi='$hobi', 
            email='$email', 
            pass='$hashed_password' 
            WHERE id='$id'";
} else {
    $sql = "UPDATE mhs SET 
            nim='$nim', 
            nama='$nama', 
            tempatlahir='$tempatlahir', 
            tanggallahir='$tgllahir', 
            jmlSaudara='$jmlSaudara', 
            alamat='$alamat', 
            kota='$kota', 
            jenisKelamin='$jk', 
            statusKeluarga='$statusKeluarga', 
            hobi='$hobi', 
            email='$email' 
            WHERE id='$id'";
}

// Eksekusi query
if (mysqli_query($koneksi, $sql)) {
    header("location:tampilDataMhs.php");
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>