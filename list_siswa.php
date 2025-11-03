<?php 
// Panggil file koneksi database
include("config.php"); 
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Siswa Baru</title>
</head>

<body>
    <header>
        <h3>Siswa yang sudah mendaftar</h3>
    </header>

    <nav>
        <a href="form_pendaftaran.php">[+] Tambah Baru</a>
    </nav>
    <br>

    <?php if(isset($_GET['status'])): ?>
    <p>
        <?php
            if($_GET['status'] == 'sukses'){
                echo "Pendaftaran siswa baru berhasil!";
            } else {
                echo "Pendaftaran gagal!";
            }
        ?>
    </p>
    <?php endif; ?>

    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Buat query untuk mengambil semua data siswa dari database
            $sql = "SELECT * FROM siswa";
            $query = mysqli_query($db, $sql);
            $no = 1; // Untuk nomor urut

            // Looping (perulangan) untuk menampilkan data
            while ($siswa = mysqli_fetch_array($query)) {
                echo "<tr>";

                echo "<td>".$no++."</td>";
                echo "<td>".$siswa['nama']."</td>";
                echo "<td>".$siswa['alamat']."</td>";
                echo "<td>".$siswa['jenis_kelamin']."</td>";
                echo "<td>".$siswa['agama']."</td>";

                // Link untuk Edit dan Hapus
                echo "<td>";
                echo "<a href='form_edit.php?id=".$siswa['id']."'>Edit</a> | ";
                echo "<a href='hapus.php?id=".$siswa['id']."' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>";
                echo "</td>";

                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <p>Total: <?php echo mysqli_num_rows($query); ?></p>

</body>
</html>