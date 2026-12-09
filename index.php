<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; 
$currentPage = 'index';
?>    
    
    <div class="navbar-pengunjung">
        <ul>
            <li><a href="index.php" class="<?php echo ($currentPage == 'index') ? 'active' : ''; ?>">Beranda</a></li>
            <li><a href="tentang.php">Tentang</a></li>
            <li><a href="fitur.php">Fitur</a></li>
            <li><a href="pages/login.php">Login</a></li>
        </ul>
    </div>

    <section class="hero-home">
        <h2>Catat Perjalanan Membacamu</h2>

        <p>
            Kelola target bacaan, simpan daftar buku, dan lihat rekap membaca setiap bulan dalam satu website sederhana.
        </p>
    </section>

    <div class="hero-action">
        <h2>Siap Memulai Perjalanan Membacamu?</h2>
        <a href="pages/register.php">
            Mulai Sekarang
        </a>
    </div>

<?php include 'includes/footer.php'; ?>