<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi, "
    SELECT peminjaman.*, anggota.nama_anggota, buku.judul_buku
    FROM peminjaman
    JOIN anggota ON peminjaman.nim = anggota.nim
    JOIN buku ON peminjaman.id_buku = buku.id_buku
    WHERE id_peminjaman = '$id'
");

$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "
        UPDATE peminjaman SET
        tanggal_kembali = '$tanggal_kembali',
        status = '$status'
        WHERE id_peminjaman = '$id'
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
</head>
<body>

<h2>Pengembalian Buku</h2>

<a href="index.php">⬅ Kembali</a>
<br><br>

<form method="post">
<table>
    <tr>
        <td>Nama Anggota</td>
        <td><?= $d['nama_anggota']; ?></td>
    </tr>

    <tr>
        <td>Judul Buku</td>
        <td><?= $d['judul_buku']; ?></td>
    </tr>

    <tr>
        <td>Tanggal Kembali</td>
        <td>
            <input type="date" name="tanggal_kembali" required>
        </td>
    </tr>

    <tr>
        <td>Status</td>
        <td>
            <select name="status">
                <option value="Dipinjam">Dipinjam</option>
                <option value="Dikembalikan">Dikembalikan</option>
            </select>
        </td>
    </tr>

    <tr>
        <td></td>
        <td>
            <button type="submit" name="update">Update</button>
        </td>
    </tr>
</table>
</form>

</body>
</html>
