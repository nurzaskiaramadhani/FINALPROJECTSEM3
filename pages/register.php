<?php 
session_start();
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>

<?php
    if(isset($_POST['register'])){

        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $password = password_hash(
            $_POST['password'],
            PASSWORD_DEFAULT
        );

        $cek = mysqli_query(
            $conn,
            "SELECT * FROM users
            WHERE email='$email'"
        );

        if(mysqli_num_rows($cek) > 0){

            echo "Email sudah digunakan!";

        }else{

            mysqli_query(
                $conn,
                "INSERT INTO users
                (nama, email, password, role)
                VALUES
                ('$nama','$email','$password', 'user')"
            );

            header("Location: login.php");
            exit();
        }
    }
?>

<body>
    <div class="akun-container">
        <div class="akun-card">
            <h2>Buat Akun</h2>

            <p>Sudah punya akun? <a href="login.php">Login</a></p>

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

                <button type="submit" name="register">Daftar</button>
            </form>
        </div>
    </div>
</body>
</html>