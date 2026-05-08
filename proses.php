<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id      = $_POST['id'];
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $foto    = $_FILES['foto']['name'];

    // Logika Upload Foto
    if ($foto != "") {
        $ext = pathinfo($foto, PATHINFO_EXTENSION);
        $new_name = time() . "_" . uniqid() . "." . $ext; // Nama file unik
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $new_name);
        $foto_db = $new_name;
    } else {
        $foto_db = "";
    }

    if ($id == "") {
        // Create (Tambah Baru)
        mysqli_query($conn, "INSERT INTO mahasiswa VALUES(NULL, '$nim', '$nama', '$jurusan', '$foto_db')");
    } else {
        // Update (Edit)
        if ($foto != "") {
            mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan', foto='$foto_db' WHERE id='$id'");
        } else {
            mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', jurusan='$jurusan' WHERE id='$id'");
        }
    }
    header("location:index.php");
}
?>