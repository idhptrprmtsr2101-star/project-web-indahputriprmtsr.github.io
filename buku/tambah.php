<?php include "../koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>➕ Tambah Buku</h2>

<form method="post">
    <input type="text" name="judul_buku" placeholder="Judul Buku" required><br><br>
    <input type="text" name="pengarang" placeholder="Pengarang" required><br><br>
    <input type="number" name="tahun_terbit" placeholder="Tahun Terbit" required><br><br>
    <button type="submit" name="simpan" class="btn">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    mysqli_query($koneksi,"
        INSERT INTO buku (judul_buku, pengarang, tahun_terbit)
        VALUES (
            '$_POST[judul_buku]',
            '$_POST[pengarang]',
            '$_POST[tahun_terbit]'
        )
    ");
    header("Location: index.php");
}
?>

</div>

</body>
</html>
