<?php
// Identitas
// NIM: a12.2024.07289
// NAMA: Zyda Azka Hafiyan

require "koneksi.php";

$id = $_GET['kode'];

// Ambil data mahasiswa berdasarkan ID tersebut
$sql = "SELECT * FROM mhs WHERE id = '$id'";
$query = mysqli_query($koneksi, $sql);
$row = mysqli_fetch_assoc($query);

$hobi_array = explode(", ", $row['hobi']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Koreksi Data Mahasiswa</title>
    <link rel="stylesheet" href="style_mhs.css"> 
</head>
<body>
    <pre>
NIM: a12.2024.07289
NAMA: Zyda Azka Hafiyan
</pre>
    
    <h2>Koreksi Data Mahasiswa</h2>
    
    <form action="simpanKoreksiMhs.php" method="POST">
        
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        NIM: <input type="text" name="nim" value="<?= $row['nim'] ?>" required><br>
        Nama: <input type="text" name="nama" value="<?= $row['nama'] ?>" required><br>
        Tempat Lahir: <textarea name="tempatlahir" required><?= $row['tempatlahir'] ?></textarea><br>
        Tanggal Lahir: <input type="date" name="tanggallahir" value="<?= $row['tanggallahir'] ?>" required><br>
        Jumlah Saudara: <input type="number" name="jmlSaudara" value="<?= $row['jmlSaudara'] ?>" required><br>
        Alamat: <textarea rows="5" cols="50" name="alamat"><?= $row['alamat'] ?></textarea><br>

        Kota:
        <select name="kota">
            <?php 
            $kota = ["Semarang", "Solo", "Brebes", "Kudus", "Demak", "Salatiga"];
            foreach($kota as $k) {
                // Cek jika kota sama dengan database, tambahkan atribut 'selected'
                $selected = ($row['kota'] == $k) ? 'selected' : '';
                echo "<option value='$k' $selected>$k</option>";
            }
            ?>
        </select>
        <br>

        Jenis Kelamin:<br>
        <input type="radio" name="jk" value="L" <?= ($row['jenisKelamin'] == 'L') ? 'checked' : '' ?> required> Laki-laki
        <input type="radio" name="jk" value="P" <?= ($row['jenisKelamin'] == 'P') ? 'checked' : '' ?> required> Perempuan
        <br>

        Status:<br>
        <input type="radio" name="statusKeluarga" value="K" <?= ($row['statusKeluarga'] == 'K') ? 'checked' : '' ?> required> Kawin
        <input type="radio" name="statusKeluarga" value="B" <?= ($row['statusKeluarga'] == 'B') ? 'checked' : '' ?> required> Belum Kawin
        <br>

        Hobi:<br>
        <input type="checkbox" name="hobi[]" value="Membaca" <?= in_array("Membaca", $hobi_array) ? 'checked' : '' ?>> Membaca <br>
        <input type="checkbox" name="hobi[]" value="Olahraga" <?= in_array("Olahraga", $hobi_array) ? 'checked' : '' ?>> Olahraga <br>
        <input type="checkbox" name="hobi[]" value="Musik" <?= in_array("Musik", $hobi_array) ? 'checked' : '' ?>> Musik <br>
        <input type="checkbox" name="hobi[]" value="Traveling" <?= in_array("Traveling", $hobi_array) ? 'checked' : '' ?>> Traveling <br>
        
        Email: <input type="email" name="email" value="<?= $row['email'] ?>" required><br>
        
        Password (Isi jika ingin mengubah): <input type="password" name="password"><br>
        <input type="submit" value="Simpan Perubahan" 
               style="
                   background-color: #007bff; 
                   color: white; 
                   padding: 10px 15px; 
                   border: none; 
                   border-radius: 5px; 
                   cursor: pointer; 
                   font-weight: bold;">

        <a href="tampilDataMhs.php" 
           style="
               background-color: #6c757d; 
               color: white; 
               padding: 10px 15px; 
               text-decoration: none; 
               border-radius: 5px; 
               font-weight: bold; 
               margin-left: 10px;
               display: inline-block;">
           Batal
        </a>
    </form>
</body>
</html>