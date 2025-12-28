<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style_mhs.css?v=1">
</head>
<body>
    <pre>
NIM: a12.2024.07289
NAMA: Zyda Azka Hafiyan
</pre>
    
    <h2>Daftar Data Mahasiswa</h2>
    <a href="tambahDataMhs.php" class="add-link">Tambah Data Baru</a>
    <br><br>

    <div class="data-container">
        <table>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jml Sdr</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>JK</th>
                <th>Status</th>
                <th>Hobi</th>
                <th>Email</th>
                <th colspan="2" style="text-align: center;">Aksi</th>
            </tr>

            <a href="cetak.php" target="_blank" 
            style="
                 background-color: #17a2b8; 
                 color: white; 
                 padding: 10px 15px; 
                 text-decoration: none; 
                 border-radius: 5px; 
                 font-weight: bold; 
                 margin-left: 10px;">
           Cetak PDF
            </a>
    <br><br>
            
            <?php while ($row = mysqli_fetch_assoc($data)) : ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nim']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['tempatlahir']) ?></td>
                <td><?= htmlspecialchars($row['tanggallahir']) ?></td>
                <td><?= htmlspecialchars($row['jmlSaudara']) ?></td>
                <td><?= htmlspecialchars($row['alamat']) ?></td>
                <td><?= htmlspecialchars($row['kota']) ?></td>
                <td><?= htmlspecialchars($row['jenisKelamin']) ?></td>
                <td><?= htmlspecialchars($row['statusKeluarga']) ?></td>
                <td><?= htmlspecialchars($row['hobi']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
               <td style="text-align: center; white-space: nowrap;">
            
            <a href="koreksiMhs.php?kode=<?= $row['id'] ?>" 
               style="
                   display: inline-block;
                   background-color: #ffc107; /* Warna Kuning */
                   color: black; 
                   padding: 6px 12px; 
                   text-decoration: none; 
                   border-radius: 4px; 
                   font-weight: bold; 
                   border: 1px solid #e0a800;
                   margin-right: 5px;">
               Edit
            </a>

            <a href="hapusMhs.php?kode=<?= $row['id'] ?>" 
               onclick="return confirm('Yakin ingin menghapus data ini?')" 
               style="
                   display: inline-block;
                   background-color: #dc3545; /* Warna Merah */
                   color: white; 
                   padding: 6px 12px; 
                   text-decoration: none; 
                   border-radius: 4px; 
                   font-weight: bold; 
                   border: 1px solid #c82333;">
               Hapus
            </a>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>