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
    <link rel="stylesheet" href="../assets/style.css">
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
    <div class="target-container">
        <div class="target-card">
            <h2>🎯 Pasang Target Baca Tahunanmu</h2>

            <p>Berapa buku yang ingin kamu baca dalam setahun ini?</p>

            <form method="POST" action="">
                <label for="">Target</label> 

                <input type="number" name="target" min="1" required>

                <button type="submit" name="simpan">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>