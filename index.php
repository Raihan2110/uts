<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa - <?= "2430511069"; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Sistem Informasi Mahasiswa</h2>
        <a href="form.php" class="btn btn-add">+ Tambah Mahasiswa</a>
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
                while ($d = mysqli_fetch_array($sql)) {
                ?>
                <tr>
                    <td><img src="uploads/<?= $d['foto']; ?>" class="thumb" onerror="this.src='https://via.placeholder.com/60?text=No+Img'"></td>
                    <td><?= $d['nim']; ?></td>
                    <td><?= $d['nama']; ?></td>
                    <td><?= $d['jurusan']; ?></td>
                    <td>
                        <a href="form.php?id=<?= $d['id']; ?>" class="edit">Edit</a>
                        <a href="hapus.php?id=<?= $d['id']; ?>" class="delete" onclick="return confirmDelete()">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <script src="script.js"></script>
</body>
</html>