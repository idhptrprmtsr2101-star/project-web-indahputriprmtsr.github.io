<?php
include "../koneksi.php";
mysqli_query($koneksi,"DELETE FROM anggota WHERE id_mahasiswa='$_GET[id]'");
header("Location: index.php");
