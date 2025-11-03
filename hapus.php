<?php
// hapus.php
include("config.php");

// Cek apakah ada parameter 'id' di URL (query string)
if (isset($_GET['id'])) {

    // Ambil id dari query string
    $id = $_GET['id'];

    // Buat query hapus
    $sql = "DELETE FROM siswa WHERE id=$id";
    $query = mysqli_query($db, $sql);

    // Cek apakah query berhasil
    if ($query) {
        // Jika berhasil, alihkan (redirect) kembali ke halaman list-siswa.php
        header('Location: list_siswa.php');
    } else {
        // Jika gagal
        die("Gagal menghapus data...");
    }

} else {
    // Jika tidak ada 'id' di URL
    die("Akses dilarang...");
}
?>