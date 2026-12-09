<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; 
$currentPage = 'tentang';
?>  

    <div class="navbar-pengunjung">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="tentang.php" class="<?php echo ($currentPage == 'tentang') ? 'active' : ''; ?>">Tentang</a></li>
            <li><a href="fitur.php">Fitur</a></li>
            <li><a href="pages/login.php">Login</a></li>
        </ul>
    </div>

    <div class="info-umum">
        <h2>Tentang Reading Tracker</h2>
        <p>Reading Tracker adalah website yang dirancang untuk membantu pengguna mengelola target bacaan, simpan daftar buku, dan melihat rekap membaca setiap bulan dalam satu website sederhana.</p>
    </div>
    
    <div class="info-umum">
        <h2>Kegunaan Reading Tracker?</h2>
        <p>Reading Tracker dibuat untuk membantu pengguna lebih mudah mengelola target bacaan mereka, menyimpan buku apa saja yang dimiliki dan memasang status bacaan untuk setiap buku, serta memberikan rekapitulasi statistik membaca setiap bulan yang menarik.</p>
    </div>

    <div class="info-umum">
        <h2>Kenapa Harus Menggunakan Reading Tracker?</h2>
        <p>Reading Tracker membantu pengguna tetap fokus dan disiplin dalam membaca dengan memberikan fitur target bacaan, bilah progres yang membantu mengukur perkembangan membaca, pengelolaan buku seperti album bacaan, dan rekap statistik yang menarik.</p>
    </div>

<?php include 'includes/footer.php'; ?>