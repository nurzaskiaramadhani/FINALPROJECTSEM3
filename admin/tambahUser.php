<?php 
session_start();
include '../config/koneksi.php';
$currentPage = 'tambahUser';

if(
    !isset($_SESSION['role'])
    ||
    $_SESSION['role'] != 'admin'
){
    header("Location: ../index.php");
    exit();
}

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password =
    password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );
    $target =
    $_POST['target'];
    $role =
    $_POST['role'];

$cek = mysqli_query(
        $conn,
        "SELECT *
        FROM users
        WHERE email='$email'"
    );

if(mysqli_num_rows($cek) > 0){
    echo "<script> alert('Email sudah digunakan!'); window.location.href='tambahUser.php'; </script>";
}else{
    mysqli_query(
        $conn,
        "INSERT INTO users
        (
        nama,
        email,
        password,
        target_bacaan,
        role
        )
        VALUES
        (
        '$nama',
        '$email',
        '$password',
        '$target',
        '$role'
        )"
    );
}

    header("Location: dashboardAdmin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <link rel="stylesheet" href="../assets/adminStyle.css">
</head>
<body>
    
    <div class="navbar-admin">
        <ul>
            <li><a href="dashboardAdmin.php" class="<?php echo ($currentPage == 'dashboardAdmin') ? 'active' : ''; ?>">Beranda</a></li>
            <li><a href="tambahUser.php" class="<?php echo ($currentPage == 'tambahUser') ? 'active' : ''; ?>">Tambah User</a></li>
            <li><a href="../pages/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="admin-form">
        <h2>Tambah User</h2>

        <p class="admin-subtitle">
            Tambahkan akun pengguna baru ke sistem.
        </p>

        <form method="POST">

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Target Bacaan</label>
            <input type="number" name="target">

            <label>Role</label>

            <select name="role">
                <option value="user">
                    User
                </option>

                <option value="admin">
                    Admin
                </option>
            </select>

            <button type="submit" name="simpan">
                Simpan
            </button>

        </form>
    </div>

</body>
</html>