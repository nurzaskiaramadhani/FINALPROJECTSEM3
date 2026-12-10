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

if(isset($_GET['id'])){
    $id_user = $_GET['id'];

    mysqli_query(
        $conn,
        "DELETE FROM books
        WHERE id_user='$id_user'"
    );

    $query = mysqli_query(
        $conn,
        "DELETE FROM users
        WHERE id_user='$id_user'"
    );

    if($query){
        echo "<script>
        alert('Akun Berhasil Dihapus');
        window.location.href='dashboardAdmin.php';
        </script>";
    }else{
        echo "<script>
        alert('Akun Gagal Dihapus');
        window.location.href='dashboardAdmin.php';
        </script>";
    }
}else{
    header("Location: dashboardAdmin.php");
    exit();
}