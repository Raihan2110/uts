<?php 
include 'koneksi.php';
$id = isset($_GET['id']) ? $_GET['id'] : '';
$nim = $nama = $jurusan = "";

if ($id != "") {
    $res = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_array($res);
    $nim = $data['nim'];
    $nama = $data['nama'];
    $jurusan = $data['jurusan'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= ($id != "") ? 'Edit' : 'Tambah'; ?> Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2><?= ($id != "") ? 'Edit Data' : 'Tambah Data'; ?></h2>
        <form action="proses.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <input type="hidden" name="id" value="<?= $id; ?>">
            
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" id="nim" value="<?= $nim; ?>">
            </div>
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="<?= $nama; ?>">
            </div>
            
            <div class="form-group">
                <label>Jurusan</label>
                <select name="jurusan" id="jurusan">
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Teknik Informatika" <?= ($jurusan == "Teknik Informatika") ? 'selected' : ''; ?>>Teknik Informatika</option>
                    <option value="Sistem Informasi" <?= ($jurusan == "Sistem Informasi") ? 'selected' : ''; ?>>Sistem Informasi</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Foto Profil (JPG/PNG, Max 2MB)</label>
                <input type="file" name="foto" id="foto">
            </div>
            
            <button type="submit" name="simpan" class="btn btn-save">Simpan Perubahan</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#666;">Batal</a>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>