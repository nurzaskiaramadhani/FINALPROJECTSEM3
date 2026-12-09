<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda</title>
    <link rel="stylesheet" href="assets/homeStyle.css">
</head>
<body>
    <h1>Reading Tracker</h1>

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
            Kelola target bacaan, simpan daftar buku, dan lihat rekap membaca setiap bulan dalam satu aplikasi sederhana.
        </p>
    </section>

    <section class="preview-section">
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
    </section>

    <div class="hero-action">
        <a href="pages/register.php">
            Mulai Sekarang
        </a>

        <a href="pages/login.php">
            Masuk
        </a>
    </div>
</body>
</html>