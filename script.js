// Validasi Form sebelum dikirim ke server
function validateForm() {
    const nim = document.getElementById('nim').value;
    const nama = document.getElementById('nama').value;
    const jurusan = document.getElementById('jurusan').value;
    const foto = document.getElementById('foto');

    if (nim === "" || nama === "" || jurusan === "") {
        alert("NIM, Nama, dan Jurusan tidak boleh kosong!");
        return false;
    }

    // Validasi file foto (jika diunggah)
    if (foto.files.length > 0) {
        const file = foto.files[0];
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        
        if (!validTypes.includes(file.type)) {
            alert("Hanya boleh mengunggah file gambar (JPG, JPEG, PNG)!");
            return false;
        }

        if (file.size > 2 * 1024 * 1024) { // 2MB
            alert("Ukuran foto maksimal adalah 2 MB!");
            return false;
        }
    }
    return true;
}

// Konfirmasi hapus data
function confirmDelete() {
    return confirm("Apakah Anda yakin ingin menghapus data mahasiswa ini?");
}