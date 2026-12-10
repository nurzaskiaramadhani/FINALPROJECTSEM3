<?php 
session_start();
include '../config/koneksi.php';
if(
    !isset($_SESSION['role'])
    ||
    $_SESSION['role'] != 'admin'
){
    header("Location: ../index.php");
    exit();
}

$currentPage = 'editUser';

$id_user = $_GET['id'];

$query = mysqli_query(
    $conn,

    "SELECT *
    FROM users
    WHERE id_user = '$id_user'"
);

$user = mysqli_fetch_assoc($query);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $target = $_POST['target'];
    $role = $_POST['role'];

    mysqli_query(
        $conn,
        "UPDATE users
        SET
        nama='$nama',
        email='$email',
        target_bacaan='$target',
        role='$role'
        WHERE
        id_user='$id_user'"
    );

    header("Location: dashboardAdmin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit user</title>
    <link rel="stylesheet" href="../assets/adminStyle.css">
</head>
<body>
    <div class="admin-form">
        <h2>Edit User</h2>

        <form method="POST" action="">
            <label for="">Nama</label>
            <input type="text" name="nama" value="<?php echo $user['nama']; ?>" required>
            <br>

            <label>Email</label>
            <input type="email" value="<?php echo $user['email']; ?>" readonly>
            <br>

            <label for="">Target Bacaan</label>
            <input type="number" name="target" value="<?php echo $user['target_bacaan']; ?>" readonly>
            <br>

            <label for="">Role</label>
            <select name="role" required>
                <option value="user" <?php echo ($user['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
            </select>
            <br>

            <button type="submit" name="update">Update</button>
    </div>
    
</body>
</html>