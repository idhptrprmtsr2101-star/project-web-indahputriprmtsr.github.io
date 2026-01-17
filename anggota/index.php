<?php
include "../koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>👩‍🎓 Data Anggota</h2>

<a href="tambah.php" class="btn">+ Tambah Anggota</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

<?php $no=1; while($row = mysqli_fetch_assoc($query)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nim']; ?></td>
    <td><?= $row['nama_mahasiswa']; ?></td>
    <td><span class="badge"><?= $row['jurusan']; ?></span></td>
    <td>
        <a href="edit.php?id=<?= $row['id_mahasiswa']; ?>" class="btn btn-edit">✏️ Edit</a>
        <a href="hapus.php?id=<?= $row['id_mahasiswa']; ?>" 
           class="btn btn-hapus"
           onclick="return confirm('Yakin hapus data?')">🗑️ Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="../index.php" class="btn btn-back">⬅ Kembali</a>

</div>

</body>
</html>
