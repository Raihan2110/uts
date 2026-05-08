<?php
include 'koneksi.php';
$id = $_GET['id'];

// Ambil nama file foto untuk dihapus dari folder uploads (opsional tapi bagus)
$res = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id='$id'");
$data = mysqli_fetch_array($res);
if ($data['foto'] != "") {
    unlink("uploads/" . $data['foto']);
}

mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
header("location:index.php");
?>