<?php
// proses-edit.php
include("config.php");

// Cek apakah tombol 'simpan' sudah diklik
if (isset($_POST['simpan'])) {

    // Ambil data dari formulir
    $id = $_POST['id']; // Ambil ID yang tersembunyi
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];

    // Buat query UPDATE untuk memperbarui data di database
    $sql = "UPDATE siswa SET nama='$nama', alamat='$alamat', jenis_kelamin='$jk', agama='$agama' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    // Cek apakah query berhasil
    if ($query) {
        // Jika berhasil, alihkan ke halaman list-siswa.php
        header('Location: list_siswa.php');
    } else {
        // Jika gagal, tampilkan pesan
        die("Gagal menyimpan perubahan...");
    }

} else {
    // Jika diakses secara paksa
    die("Akses dilarang...");
}
?>