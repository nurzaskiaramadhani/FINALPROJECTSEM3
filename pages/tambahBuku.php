<?php
session_start();
include '../config/koneksi.php';

if(!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}

if(isset($_POST['simpan'])) {
    $id_user = $_SESSION['id_user'];

    $judul = mysqli_real_escape_string(
        $conn,
        $_POST['judul']
    );

    $penulis = mysqli_real_escape_string(
        $conn,
        $_POST['penulis']
    );

    $kategori = $_POST['kategori'];
    $status = $_POST['status'];
    $bulan_baca = $_POST['bulan_baca'];

    $query = mysqli_query(
        $conn, "INSERT INTO books 
        (id_user, judul, penulis, kategori, status, bulan_baca)
        VALUES ('$id_user', '$judul', '$penulis', '$kategori', '$status', '$bulan_baca')"
    );

    if($query) {
        echo "<script>
        alert('Buku Berhasil Ditambahkan!');
        window.location.href='kelolaBuku.php';
        </script>";
    } else {
        echo "Buku Gagal Ditambahkan!";
    }
}

$currentPage = 'tambah';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="hero">
        <h2>Tambah Buku</h2>

        <p>
            Ada buku baru nih...
        </p>
    </div>

    <div class="navbar">
        <ul>
            <li><a href="dashboard.php">Beranda</a></li>
            <li><a href="tracking.php">Tracking</a></li>
            <li><a href="tambahBuku.php" class="<?php echo ($currentPage == 'tambah') ? 'active' : ''; ?>">Tambah Buku</a></li>
            <li><a href="kelolaBuku.php">Kelola Buku</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>

    <form action="" method="POST" class="tambah-buku">
        <label for="">Judul Buku</label> <br>
        <input type="text" name="judul" id="">

        <br> <br>

        <label for="" method="POST">Penulis</label> <br>
        <input type="text" name="penulis">

        <br> <br>

        <label for="">Kategori</label> <br>
        <select name="kategori" id="kategori" required>
            <option value="">Pilih</option>
            <option value="Fiksi">Fiksi</option>
            <option value="Nonfiksi">Nonfiksi</option>
        </select>

        <br> <br>

        <label for="">Status</label> <br>
        <select name="status" id="status" required>
            <option value="">Pilih</option>
            <option value="Selesai">Selesai</option>
            <option value="Sedang Dibaca">Sedang Dibaca</option>
            <option value="Untuk Dibaca">Untuk Dibaca</option>
        </select>

        <br> <br>

        <label for="">Bulan Baca</label> <br>
        <select name="bulan_baca" id="bulanBaca" required>
            <option value="">Pilih</option>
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

        <button type="submit" name="simpan">Tambah Buku</button>
    </form>
</body>
</html>