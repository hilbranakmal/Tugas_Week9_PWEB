<?php
// proses-pendaftaran.php

// Panggil file koneksi database kita
include("config.php");

// Cek apakah tombol 'daftar' sudah diklik atau belum?
if (isset($_POST['daftar'])) {

    // Ambil data dari formulir
    // 'nama' diambil dari <input name="nama">
    $nama = $_POST['nama'];

    // 'alamat' diambil dari <textarea name="alamat">
    $alamat = $_POST['alamat'];

    // 'jenis_kelamin' diambil dari <input name="jenis_kelamin">
    $jk = $_POST['jenis_kelamin'];

    // 'agama' diambil dari <select name="agama">
    $agama = $_POST['agama'];

    // Buat query SQL untuk memasukkan data ke database
    $sql = "INSERT INTO siswa (nama, alamat, jenis_kelamin, agama) 
            VALUE ('$nama', '$alamat', '$jk', '$agama')";
    $query = mysqli_query($db, $sql);

    // Cek apakah query berhasil disimpan
    if ($query) {
        // Jika berhasil, alihkan (redirect) ke halaman list-siswa.php dengan status=sukses
        header('Location: list_siswa.php?status=sukses');
    } else {
        // Jika gagal, alihkan kembali dengan status=gagal
        header('Location: list_siswa.php?status=gagal');
    }

} else {
    // Jika ada yang mencoba mengakses file ini secara langsung tanpa menekan tombol daftar
    die("Akses dilarang...");
}
?>