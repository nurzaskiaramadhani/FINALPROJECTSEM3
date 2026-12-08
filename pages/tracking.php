<?php
session_start();
include '../config/koneksi.php';


if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

$id_user = $_SESSION ['id_user'];

$bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$currentPage = 'tracking';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tracking</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

    <div class="hero">
        <h2>Tracking</h2>

        <p>
            Cara cek bacaanmu perbulan dengan cepat.
        </p>
    </div>

    <div class="navbar">
        <ul>
            <li><a href="dashboard.php">Beranda</a></li>
            <li><a href="tracking.php" class="<?php echo ($currentPage == 'tracking') ? 'active' : ''; ?>">Tracking</a></li>
            <li><a href="tambahBuku.php">Tambah Buku</a></li>
            <li><a href="kelolaBuku.php">Kelola Buku</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>

    <div class="bulanList">
        <?php 
        foreach ($bulan as $nama_bulan){
            $query = mysqli_query(
                $conn,
                "SELECT COUNT(*) as jumlah
                FROM books 
                WHERE id_user = '$id_user'
                AND bulan_baca = '$nama_bulan'"
            );

            $data = mysqli_fetch_assoc($query);
        ?>

        <a
            href="?bulan=<?php echo $nama_bulan; ?>#detail-bulan"
            class="bulanCard">

            <h3><?php echo $nama_bulan; ?></h3>

            <p>
                <?php echo $data['jumlah']; ?> Buku
            </p>

        </a>

        <?php } ?>
    </div>

    <?php

    if(isset($_GET['bulan'])){
        $bulan_dipilih = $_GET['bulan'];

        echo "
        <div class='detail-title'>
            <h2>Reading Recap • <span>$bulan_dipilih</span></h2>
        </div>";

        $query_buku = mysqli_query(
            $conn,
            "SELECT * FROM books
            WHERE id_user = '$id_user'
            AND bulan_baca = '$bulan_dipilih'"
        );

        $nomor = 1;
    

    ?>

    <div class="receipt-container" id="detail-bulan">
        <?php

        while($buku = mysqli_fetch_assoc($query_buku)){
        ?>
        <div class="tracking-item">

            <div class="tracking-number">
                <?php echo str_pad($nomor, 2, '0', STR_PAD_LEFT); ?>
            </div>

            <h3>
                <?php echo $buku['judul']; ?>
            </h3>

            <p>
                <?php echo $buku['penulis']; ?>
            </p>

            <div class="tracking-meta">
                <span class="status">
                    <?php echo $buku['status']; ?>
                </span>
            </div>

        </div>

    <?php
    $nomor++;
    }
    }
    ?>
    </div>
</body>
</html>