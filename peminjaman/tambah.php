<?php
include "../koneksi.php";

$anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
$buku = mysqli_query($koneksi, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>➕ Tambah Peminjaman</h2>

<form method="post">

    <select name="nim" required>
        <option value="">-- Pilih Anggota --</option>
        <?php while($a = mysqli_fetch_assoc($anggota)) { ?>
            <option value="<?= $a['nim']; ?>">
                <?= $a['nim']; ?> - <?= $a['nama_mahasiswa']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <select name="id_buku" required>
        <option value="">-- Pilih Buku --</option>
        <?php while($b = mysqli_fetch_assoc($buku)) { ?>
            <option value="<?= $b['id_buku']; ?>">
                <?= $b['judul_buku']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    <input type="date" name="tanggal_pinjam" required><br><br>
    <input type="date" name="tanggal_kembali" required><br><br>

    <select name="status" required>
        <option value="Dipinjam">Dipinjam</option>
        <option value="Dikembalikan">Dikembalikan</option>
    </select>
    <br><br>

    <button type="submit" name="simpan" class="btn">Simpan</button>

</form>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($koneksi,"
        INSERT INTO peminjaman 
        (nim, id_buku, tanggal_pinjam, tanggal_kembali, status)
        VALUES (
            '$_POST[nim]',
            '$_POST[id_buku]',
            '$_POST[tanggal_pinjam]',
            '$_POST[tanggal_kembali]',
            '$_POST[status]'
        )
    ");
    header("Location: index.php");
}
?>

</div>

</body>
</html>
