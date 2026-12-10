<?php

include '../config/koneksi.php';

$query = mysqli_query(
    $conn,
    "SELECT
        users.id_user,
        users.nama,
        users.email,
        users.target_bacaan,
        COUNT(books.id_book) AS total_buku

    FROM users
    LEFT JOIN books
    ON users.id_user = books.id_user
    WHERE users.role = 'user'
    GROUP BY users.id_user"
);

$currentPage = 'dashboardAdmin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/adminStyle.css">
</head>
<body>
    <h1>Dashboard Admin</h1>

    <div class="navbar-admin">
        <ul>
            <li><a href="dashboardAdmin.php" class="<?php echo ($currentPage == 'dashboardAdmin') ? 'active' : ''; ?>">Beranda</a></li>
            <li><a href="tambahUser.php">Tambah User</a></li>
            <li><a href="../pages/logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="tabel-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Target Bacaan</th>
                    <th>Total Buku</th>
                    <th>Kelola</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><?php echo $row['id_user']; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['target_bacaan']; ?></td>
                        <td><?php echo $row['total_buku']; ?></td>
                        <td class="tombol-kelola">
                            <a href="editUser.php?id=<?php echo $row['id_user']; ?>" class="tombol-edit">
                                Edit
                            </a>

                            <a href="hapusUser.php?id=<?php echo $row['id_user']; ?>" onclick="return confirm('Yakin ingin menghapus user ini?')" class="tombol-hapus">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>