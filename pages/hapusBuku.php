<?php
session_start();
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit();
}

include '../config/koneksi.php';

if(isset($_GET['id'])){
    $id_book = $_GET['id'];
    
    $query = "DELETE FROM books WHERE id_book = '$id_book'";
    if(mysqli_query($conn, $query)) {
        echo "<script>
        alert('Buku Berhasil Dihapus');
        window.location.href='kelolaBuku.php';
        </script>";
    } else {
        echo "<script>
        alert('Buku Gagal Dihapus');
        window.location.href='kelolaBuku.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Buku Tidak Ditemukan');
        window.location.href='kelolaBuku.php';
        </script>";
}
?>