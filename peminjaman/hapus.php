<?php
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "
    DELETE FROM peminjaman 
    WHERE id_peminjaman = '$id'
");

header("location:index.php");
?>
