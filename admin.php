<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Golden Hour Studio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="logo" style="margin-bottom: 2rem;">Admin <span>Panel</span></div>
            <ul>
                <li><a href="admin.php" class="active">Dashboard</a></li>
                <li><a href="admin_paket.php">Kelola Paket</a></li>
                <li><a href="admin_data_booking.php">Data Booking</a></li>
                <li><a href="logout.php" style="color: #d9534f;">Logout</a></li>
                <li><a href="index.php" style="margin-top: 2rem; color: #888;">&larr; Ke Website Utama</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h2>Dashboard</h2>
            <p>Selamat datang di panel admin Golden Hour Studio.</p>
            
            <div class="packages-grid" style="margin-top: 2rem;">
                <?php
                $q_paket = "SELECT COUNT(*) as total FROM paket_foto";
                $r_paket = mysqli_query($conn, $q_paket);
                $d_paket = mysqli_fetch_assoc($r_paket);

                $q_book = "SELECT COUNT(*) as total FROM booking";
                $r_book = mysqli_query($conn, $q_book);
                $d_book = mysqli_fetch_assoc($r_book);
                ?>
                <div class="card">
                    <h3>Total Paket Foto</h3>
                    <div class="price"><?= $d_paket['total'] ?></div>
                    <a href="admin_paket.php" class="btn btn-secondary">Kelola</a>
                </div>
                <div class="card">
                    <h3>Total Booking</h3>
                    <div class="price"><?= $d_book['total'] ?></div>
                    <a href="admin_data_booking.php" class="btn btn-secondary">Lihat Data</a>
                </div>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>

