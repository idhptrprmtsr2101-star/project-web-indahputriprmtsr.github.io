<?php include "../koneksi.php"; ?>

<h2>Tambah Petugas</h2>

<form method="post">
    Nama Petugas <br>
    <input type="text" name="nama"><br><br>

    Username <br>
    <input type="text" name="username"><br><br>

    Password <br>
    <input type="text" name="password"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO petugas VALUES (
        NULL,
        '$_POST[nama]',
        '$_POST[username]',
        '$_POST[password]'
    )");

    header("Location: index.php");
}
?>
