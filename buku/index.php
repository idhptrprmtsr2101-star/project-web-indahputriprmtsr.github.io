<?php
include "../koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>📚 Data Buku</h2>

<a href="tambah.php" class="btn">+ Tambah Buku</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Judul Buku</th>
        <th>Pengarang</th>
        <th>Tahun Terbit</th>
        <th>Aksi</th>
    </tr>

<?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['judul_buku']; ?></td>
    <td><?= $row['pengarang']; ?></td>
    <td><span class="badge"><?= $row['tahun_terbit']; ?></span></td>
    <td>
        <a href="edit.php?id=<?= $row['id_buku']; ?>" class="btn btn-edit">✏️ Edit</a>
        <a href="hapus.php?id=<?= $row['id_buku']; ?>" 
           class="btn btn-hapus"
           onclick="return confirm('Yakin hapus buku?')">🗑️ Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="../index.php" class="btn btn-back">⬅ Kembali</a>

</div>

</body>
</html>
