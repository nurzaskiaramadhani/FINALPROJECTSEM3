<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitur</title>
</head>
<body>
    <div class="navbar-pengunjung">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="tentang.php">Tentang</a></li>
            <li><a href="fitur.php" class="<?php echo ($currentPage == 'fitur') ? 'active' : ''; ?>">Fitur</a></li>
            <li><a href="pages/login.php">Login</a></li>
        </ul>
    </div>
    
</body>
</html>