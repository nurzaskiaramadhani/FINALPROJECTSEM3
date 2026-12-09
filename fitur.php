<?php include 'includes/meta.php'; ?>
<?php include 'includes/header.php'; 
$currentPage = 'fitur';
?>  

    <div class="navbar-pengunjung">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="tentang.php">Tentang</a></li>
            <li><a href="fitur.php" class="<?php echo ($currentPage == 'fitur') ? 'active' : ''; ?>">Fitur</a></li>
            <li><a href="pages/login.php">Login</a></li>
        </ul>
    </div>

    <div class="fitur-header">
        <h1>Fitur Reading Tracker</h1>

        <p>Semua fitur yang dirancang untuk membantu perjalanan membaca menjadi lebih teratur dan menyenangkan.</p>

    </div>
    
    <section class="preview-section">

        <div class="preview-card">
            <h3>👤 Profil Pengguna</h3>
            <p>Buat dan kelola data bacaanmu secara pribadi.</p>
        </div>

        <div class="preview-card">
            <h3>📊 Dashboard</h3>
            <p>Menampilkan statistik membaca secara keseluruhan dan target baca tahunan.</p>
        </div>

        <div class="preview-card">
            <h3>🎯 Target Bacaan</h3>
            <p>Pasang target membaca tahunanmu.</p>
        </div>

        <div class="preview-card">
            <h3>📚 Kelola Buku</h3>
            <p>Simpan dan atur daftar buku yang dibaca.</p>
        </div>

        <div class="preview-card">
            <h3>📖 Reading Recap</h3>
            <p>Lihat rekap bacaan setiap bulan.</p>
        </div>

        <div class="preview-card">
            <h3>🔍 Pencarian Buku</h3>
            <p>Cari dan temukan buku di dalam album bacaanmu.</p>
        </div>

    </section>

<?php include 'includes/footer.php'; ?>