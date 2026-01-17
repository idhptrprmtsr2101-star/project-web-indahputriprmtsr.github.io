<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>➕ Tambah Anggota</h2>

<form method="post">
    <input type="text" name="nim" placeholder="NIM" required><br><br>
    <input type="text" name="nama_mahasiswa" placeholder="Nama Mahasiswa" required><br><br>
    <input type="text" name="jurusan" placeholder="Jurusan" required><br><br>
    <button type="submit" name="simpan" class="btn">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($koneksi,"
        INSERT INTO anggota (nim, nama_mahasiswa, jurusan)
        VALUES (
            '$_POST[nim]',
            '$_POST[nama_mahasiswa]',
            '$_POST[jurusan]'
        )
    ");
    header("Location: index.php");
}
?>

</div>

</body>
</html>
