<?php
include "../koneksi.php";
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM buku WHERE id_buku='$_GET[id]'")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

<h2>✏️ Edit Buku</h2>

<form method="post">
    <input type="text" name="judul_buku" value="<?= $data['judul_buku']; ?>"><br><br>
    <input type="text" name="pengarang" value="<?= $data['pengarang']; ?>"><br><br>
    <input type="number" name="tahun_terbit" value="<?= $data['tahun_terbit']; ?>"><br><br>
    <button type="submit" name="update" class="btn">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    mysqli_query($koneksi,"
        UPDATE buku SET
        judul_buku='$_POST[judul_buku]',
        pengarang='$_POST[pengarang]',
        tahun_terbit='$_POST[tahun_terbit]'
        WHERE id_buku='$_GET[id]'
    ");
    header("Location: index.php");
}
?>

</div>

</body>
</html>
