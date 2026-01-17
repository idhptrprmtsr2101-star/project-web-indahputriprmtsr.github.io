<?php
include "../koneksi.php";
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM petugas WHERE id_petugas='$id'"));
?>

<h2>Edit Petugas</h2>

<form method="post">
    Nama Petugas <br>
    <input type="text" name="nama" value="<?= $data['nama_petugas'] ?>"><br><br>

    Username <br>
    <input type="text" name="username" value="<?= $data['username'] ?>"><br><br>

    Password <br>
    <input type="text" name="password" value="<?= $data['password'] ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE petugas SET
        nama_petugas='$_POST[nama]',
        username='$_POST[username]',
        password='$_POST[password]'
        WHERE id_petugas='$id'
    ");

    header("Location: index.php");
}
?>
