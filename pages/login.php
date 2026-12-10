<?php
session_start();
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<?php

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE email='$email'"
    );

    $user = mysqli_fetch_assoc($query);

    if($user && password_verify($password,$user['password'])){

        $_SESSION['id_user'] =
        $user['id_user'];

        $_SESSION['nama'] =
        $user['nama'];

        $_SESSION['role'] =
        $user['role'];

        if($user['role'] == 'admin') {
            header("Location: ../admin/dashboardAdmin.php");
            exit();
        } else{
            if($user['target_bacaan'] == 0){
                header("Location: setTarget.php");
            } else{
                header("Location: dashboard.php");
                exit();
            }  
        }

    }else{

        echo "Email atau password salah";
    }
}
?>

<body>
    <div class="akun-container">
        <div class="akun-card">
            <h2>Login</h2>

            <p>Belum punya akun? <a href="register.php">Buat Akun</a></p>

            <form method="POST" class="masuk-akun" action="">
                <label for="">Username</label> 
                <br>
                <input type="text" name="nama" required> <br> <br>

                <label for="">Email</label> 
                <br>
                <input type="email" name="email" required> <br> <br>

                <label for="">Password</label> 
                <br>
                <input type="password" name="password" required> <br> <br>

                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </div>
</body>
</html>