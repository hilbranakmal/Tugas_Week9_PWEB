<?php
include("config.php");

// Cek apakah ada parameter 'id' di URL
if (!isset($_GET['id'])) {
    // Jika tidak ada 'id', kembalikan ke list-siswa.php
    header('Location: list_siswa.php');
}

// Ambil 'id' dari URL
$id = $_GET['id'];

// Buat query untuk mengambil data siswa berdasarkan id
$sql = "SELECT * FROM siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query); // Ambil data

// Jika data tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Siswa</title>
</head>
<body>
    <header>
        <h3>Formulir Edit Siswa</h3>
    </header>

    <form action="proses_edit.php" method="POST">
        <fieldset>
            <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>" />

            <p>
                <label for="nama">Nama: </label>
                <input type="text" name="nama" placeholder="Nama lengkap" value="<?php echo $siswa['nama']; ?>" />
            </p>
            <p>
                <label for="alamat">Alamat: </label>
                <textarea name="alamat"><?php echo $siswa['alamat']; ?></textarea>
            </p>
            <p>
                <label for="jenis_kelamin">Jenis Kelamin: </label>
                <?php $jk = $siswa['jenis_kelamin']; ?>
                <label><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jk == 'laki-laki') ? 'checked' : ''; ?>> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jk == 'perempuan') ? 'checked' : ''; ?>> Perempuan</label>
            </p>
            <p>
                <label for="agama">Agama: </label>
                <?php $agama = $siswa['agama']; ?>
                <select name="agama">
                    <option <?php echo ($agama == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                    <option <?php echo ($agama == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                    <option <?php echo ($agama == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                    <option <?php echo ($agama == 'Budha') ? 'selected' : ''; ?>>Budha</option>
                    <option <?php echo ($agama == 'Katolik') ? 'selected' : ''; ?>>Katolik</option>
                </select>
            </p>
            <p>
                <input type="submit" value="Simpan" name="simpan" />
            </p>
        </fieldset>
    </form>
</body>
</html>