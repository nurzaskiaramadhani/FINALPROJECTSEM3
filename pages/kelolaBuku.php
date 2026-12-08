<?php
session_start();
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

if(isset($_GET['searchInput']) && $_GET['searchInput'] != ''){
    $searchInput = mysqli_real_escape_string(
        $conn,
        $_GET['searchInput']
    );

    $query = mysqli_query(
        $conn, 
        "SELECT * FROM books
        WHERE id_user = '$id_user'
        AND (judul LIKE '%$searchInput%'
            OR penulis LIKE '%$searchInput%'
            OR kategori LIKE '%$searchInput%')"
    );
} else {
    $query = mysqli_query(
        $conn,
        "SELECT *
         FROM books
         WHERE id_user='$id_user'"
    );
}

$currentPage = 'kelola';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="hero">
        <h2>Kelola Buku</h2>

        <p>
            Cari, edit, dan kelola daftar bacaanmu.
        </p>
    </div>

    <div class="navbar">
        <ul>
            <li><a href="dashboard.php">Beranda</a></li>
            <li><a href="tracking.php">Tracking</a></li>
            <li><a href="tambahBuku.php">Tambah Buku</a></li>
            <li><a href="kelolaBuku.php" class="<?php echo ($currentPage == 'kelola') ? 'active' : ''; ?>">Kelola Buku</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>

    <form class="cariBuku" action="" method="GET">
        <input type="text" name="searchInput" id="searchInput" placeholder="Cari judul, penulis, atau kategori..." value="<?php echo isset($_GET['searchInput']) ? $_GET['searchInput'] : ''; ?>">

        <button type="submit">
            Cari
        </button>
    </form>

    <div class="container">
        <?php 

        if(mysqli_num_rows($query) == 0){
            echo "<p>Buku, penulis, atau kategori tidak ditemukan.</p>";
        }
        
        while($buku = mysqli_fetch_assoc($query)){
        ?>

        <div class="bookcard">
            <h3><?php echo $buku['judul']?></h3>

            <p class="penulis"> 
                <?php echo $buku['penulis']?>
            </p>

            <p> 📚
                <?php echo $buku['kategori']?>
            </p>

            <p> 🏷️
                <?php echo $buku['status']?>
            </p>

            <p> 🗓️
                <?php echo $buku['bulan_baca']?>
            </p>

            <div class="book-action">
                <a href="editBuku.php?id=<?php echo $buku['id_book']; ?>" class="tombol-edit">
                    Edit
                </a>

                <a
                    href="hapusBuku.php?id=<?php echo $buku['id_book']; ?>"
                    onclick="return confirm('Yakin ingin menghapus buku ini?')" class="tombol-hapus">
                    Hapus
                </a>
            </div>
        </div>

        <?php } ?>
    </div>
</body>
</html>