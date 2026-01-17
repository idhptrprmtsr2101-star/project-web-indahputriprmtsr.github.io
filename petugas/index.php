<?php
include "../koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM petugas");
?>

<h2>Data Petugas</h2>
<a href="tambah.php">Tambah Petugas</a>
<br><br>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama Petugas</th>
    <th>Username</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach($data as $d): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama_petugas'] ?></td>
    <td><?= $d['username'] ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_petugas'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $d['id_petugas'] ?>" onclick="return confirm('Hapus data?')">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<br>
<a href="../index.php">⬅ Kembali ke Menu</a>
