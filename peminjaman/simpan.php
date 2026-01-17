<?php
include "../koneksi.php";

if(isset($_POST['simpan'])){
    $nim = $_POST['nim'];
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $status = $_POST['status'];

    $query = mysqli_query($koneksi,"
        INSERT INTO peminjaman 
        (nim, id_buku, tanggal_pinjam, tanggal_kembali, status)
        VALUES
        ('$nim','$id_buku','$tanggal_pinjam','$tanggal_kembali','$status')
    ");

    if($query){
        header("Location: index.php");
    }else{
        echo "Gagal menyimpan data";
    }
}
?>
