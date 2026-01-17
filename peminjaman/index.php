<?php
include "../koneksi.php";

$query = mysqli_query($koneksi,"
    SELECT p.*, 
           a.nama_mahasiswa, 
           b.judul_buku
    FROM peminjaman p
    JOIN anggota a ON p.nim = a.nim
    JOIN buku b ON p.id_buku = b.id_buku
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>📦 Data Peminjaman</h2>

<a href="tambah.php" class="btn">+ Tambah Peminjaman</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Judul Buku</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Status</th>
    </tr>

<?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nim']; ?></td>
    <td><?= $row['nama_mahasiswa']; ?></td>
    <td><?= $row['judul_buku']; ?></td>
    <td><?= $row['tanggal_pinjam']; ?></td>
    <td><?= $row['tanggal_kembali']; ?></td>
    <td>
        <span class="badge">
            <?= $row['status']; ?>
        </span>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="../index.php" class="btn btn-back">⬅ Kembali</a>

</div>

</body>
</html>
