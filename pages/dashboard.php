<?php
session_start();
include '../config/koneksi.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE id_user='$id_user'"
);

$user = mysqli_fetch_assoc($data);

if($user['target_bacaan'] == 0){
    header("Location: setTarget.php");
    exit();
}

$q_total = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
    FROM books
    WHERE id_user = '$id_user'"
);
$total = mysqli_fetch_assoc($q_total);

$q_selesai = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS selesai
    FROM books
    WHERE id_user = '$id_user' 
    AND status = 'Selesai'"
);
$selesai = mysqli_fetch_assoc($q_selesai);

$q_sedang_dibaca = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS dibaca
    FROM books
    WHERE id_user = '$id_user'
    AND status = 'Sedang Dibaca'"
);
$sedang_dibaca = mysqli_fetch_assoc($q_sedang_dibaca);

$q_untuk_dibaca = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS belumdibaca
    FROM books
    WHERE id_user = '$id_user'
    AND status = 'Untuk Dibaca'"
);
$untuk_dibaca = mysqli_fetch_assoc($q_untuk_dibaca);

$target = $user['target_bacaan'];
$total_selesai = $selesai['selesai'];
if($target > 0){
    $progres = ($total_selesai / $target) * 100;
} elseif($total_selesai > $target) {
    $progres = 100;
} else {
    $progres = 0;
}

$currentPage = 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="hero">
        <h2>Reading Tracking</h2>

        <p>
            Mulai pantau hobi membacamu secara konsisten!
        </p>
    </div>

    <div class="navbar">
        <ul>
            <li><a href="dashboard.php" class="<?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">Beranda</a></li>
            <li><a href="tracking.php">Tracking</a></li>
            <li><a href="tambahBuku.php">Tambah Buku</a></li>
            <li><a href="kelolaBuku.php">Kelola Buku</a></li>
            <li><a href="logout.php" class="logout">Logout</a></li>
        </ul>
    </div>


    <div class="hero">
        <h3>
            Selamat Datang, 
            <?php echo $_SESSION['nama']; ?>
        </h3>

        <p>
            Target Baca Kamu Tahun Ini :
            <span>
                <?php echo $user['target_bacaan']; ?>
            </span>
            buku
        </p>
    </div>

    <div class="progres">
        <div class="progres-bar"
            style="width: <?php echo round($progres); ?>%;">
         
            <?php echo round($progres); ?>%
        </div>
    </div> <br>

    <div class="stat-container">
        <div class="stat-card">
            <span>📚 Total Buku</span>
            <h3><?php echo $total['total']; ?></h3>
        </div>

        <div class="stat-card">
            <span>✅ Selesai</span>
            <h3><?php echo $selesai['selesai']; ?></h3>
        </div>

        <div class="stat-card">
            <span>📖 Sedang Dibaca</span>
            <h3><?php echo $sedang_dibaca['dibaca']; ?></h3>
        </div>

        <div class="stat-card">
            <span>📝 Untuk Dibaca</span>
            <h3><?php echo $untuk_dibaca['belumdibaca']; ?></h3>
        </div>
    </div>
</body>
</html>