<?php
include "../koneksi.php";
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM anggota WHERE id_mahasiswa='$_GET[id]'")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>✏️ Edit Anggota</h2>

<form method="post">
    <input type="text" name="nim" value="<?= $data['nim']; ?>"><br><br>
    <input type="text" name="nama_mahasiswa" value="<?= $data['nama_mahasiswa']; ?>"><br><br>
    <input type="text" name="jurusan" value="<?= $data['jurusan']; ?>"><br><br>
    <button type="submit" name="update" class="btn">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($koneksi,"
        UPDATE anggota SET
        nim='$_POST[nim]',
        nama_mahasiswa='$_POST[nama_mahasiswa]',
        jurusan='$_POST[jurusan]'
        WHERE id_mahasiswa='$_GET[id]'
    ");
    header("Location: index.php");
}
?>

</div>

</body>
</html>
