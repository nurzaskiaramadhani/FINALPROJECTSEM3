<?php
session_start();

include '../config/koneksi.php';

if(isset($_GET['id'])){
    $id_book = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM books WHERE id_book = '$id_book'");
    $data = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Buku Tidak Ditemukan')</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="hero">
        <h2>Edit Buku</h2>

        <p>
            Perbarui informasi buku yang ingin diubah.
        </p>
    </div>

    <div class="navbar">
        <ul>
            <li><a href="dashboard.php">Beranda</a></li>
            <li><a href="tracking.php">Tracking</a></li>
            <li><a href="tambahBuku.php">Tambah Buku</a></li>
            <li><a href="kelolaBuku.php">Kelola Buku</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>

    <form action="" method="POST" class="edit-buku">
        <label for="">Judul Buku</label> <br>
        <input type="text" name="judul" value="<?= $data['judul']?>">

        <br> <br>

        <label for="" method="POST">Penulis</label> <br>
        <input type="text" name="penulis" value="<?= $data['penulis']?>">

        <br> <br>

        <label for="">Kategori</label> <br>
        <select name="kategori" id="kategori" required>
            <option value="<?= $data['kategori']?>">Pilih</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Nonfiksi">Nonfiksi</option>
        </select>

        <br> <br>

        <label for="">Status</label> <br>
        <select name="status" id="status" required>
            <option value="<?= $data['status']?>">Pilih</option>
            <option value="Selesai">Selesai</option>
            <option value="Sedang Dibaca">Sedang Dibaca</option>
            <option value="Untuk Dibaca">Untuk Dibaca</option>
        </select>

        <br> <br>

        <label for="">Bulan Baca</label> <br>
        <select name="bulan_baca" id="bulanBaca" required>
            <option value="<?= $data['bulan_baca']?>">Pilih</option>
            <option value="Januari">Januari</option>
            <option value="Februari">Februari</option>
            <option value="Maret">Maret</option>
            <option value="April">April</option>
            <option value="Mei">Mei</option>
            <option value="Juni">Juni</option>
            <option value="Juli">Juli</option>
            <option value="Agustus">Agustus</option>
            <option value="September">September</option>
            <option value="Oktober">Oktober</option>
            <option value="November">November</option>
            <option value="Desember">Desember</option>
        </select>

        <br> <br>

        <button type="submit" name="simpan">Simpan Perubahan</button>
    </form>

    <?php 

    if(isset($_POST['simpan'])) {
        $judul = mysqli_real_escape_string(
        $conn, $_POST['judul']);
        $penulis = mysqli_real_escape_string(
        $conn, $_POST['penulis']);
        $kategori = $_POST['kategori'];
        $status = $_POST['status'];
        $bulan_baca = $_POST['bulan_baca'];

        $query = "UPDATE books 
                SET judul = '$judul', penulis = '$penulis', kategori = '$kategori', status = '$status', bulan_baca = '$bulan_baca'
                WHERE id_book = '$id_book' ";
        if(mysqli_query($conn, $query)) {
            header("Location: kelolaBuku.php");
            exit();
        }
        else {
            echo "Gagal Edit Buku". mysqli_error($conn);
        }
    }
    ?>
</body>
</html>