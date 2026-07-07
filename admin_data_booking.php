<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once 'config.php';

$message = "";

// Handle Update Status Booking
if (isset($_GET['action']) && $_GET['action'] == 'confirm' && isset($_GET['id'])) {
    $id_konfirm = mysqli_real_escape_string($conn, $_GET['id']);
    $konfirm_query = "UPDATE booking SET status = 'Dikonfirmasi' WHERE id_booking = '$id_konfirm'";
    if (mysqli_query($conn, $konfirm_query)) {
        $message = "<div class='alert alert-success'>Status booking berhasil diubah menjadi Dikonfirmasi.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Booking - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="logo" style="margin-bottom: 2rem;">Admin <span>Panel</span></div>
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="admin_paket.php">Kelola Paket</a></li>
                <li><a href="admin_data_booking.php" class="active">Data Booking</a></li>
                <li><a href="logout.php" style="color: #d9534f;">Logout</a></li>
                <li><a href="index.php" style="margin-top: 2rem; color: #888;">&larr; Ke Website Utama</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h2>Data Booking Pelanggan</h2>
            <?= $message ?>

            <div class="table-responsive" style="margin-top: 2rem;">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Pelanggan</th>
                            <th>No HP</th>
                            <th>Paket</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT b.*, p.nama_paket FROM booking b JOIN paket_foto p ON b.id_paket = p.id_paket ORDER BY b.tanggal_booking ASC";
                        $result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>#{$row['id_booking']}</td>";
                                echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_paket']) . "</td>";
                                echo "<td>" . date('d M Y', strtotime($row['tanggal_booking'])) . "</td>";
                                echo "<td>" . htmlspecialchars($row['lokasi']) . "</td>";
                                echo "<td><strong>{$row['status']}</strong></td>";
                                echo "<td>";
                                if ($row['status'] == 'Menunggu Konfirmasi') {
                                    echo "<a href='admin_data_booking.php?action=confirm&id={$row['id_booking']}' class='btn' style='padding: 5px 10px; font-size: 0.8rem;' onclick=\"return confirm('Yakin ingin konfirmasi booking ini?');\">Konfirmasi</a>";
                                } else {
                                    echo "<span style='color: #28a745;'>OK</span>";
                                }
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='text-align:center;'>Belum ada data booking.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>

