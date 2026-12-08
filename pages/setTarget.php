<?php
session_start();
include '../config/koneksi.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Target Bacaan</title>
</head>

<?php

if(isset($_POST['simpan'])){

    $target = $_POST['target'];
    $id_user = $_SESSION['id_user'];

    mysqli_query(
        $conn,
        "UPDATE users
        SET target_bacaan='$target'
        WHERE id_user='$id_user'"
    );

    header("Location: dashboard.php");
    exit();
}
?>

<body>
    <h2>Pasang Target Baca Tahunanmu</h2>

    <form method="POST" action="">
        <label for="">Target</label> 
        <br>

        <input type="text" name="target" min="1" required>
        <br> <br>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>