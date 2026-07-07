<?php
require_once 'config.php';

$message = "";

// Handle Delete Booking
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_del = $_GET['id'];
    $del_query = "DELETE FROM booking WHERE id_booking = '$id_del'";
    if (mysqli_query($conn, $del_query)) {
        $message = "<div class='alert alert-success'>Booking berhasil dibatalkan.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Gagal membatalkan booking.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Booking - Golden Hour Studio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <div class="logo">Golden <span>Hour</span></div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="paket.php">Paket Foto</a></li>
                <li><a href="booking.php">Booking</a></li>
                <li><a href="data_booking.php" class="active">Data Booking</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Data Booking Anda</h2>
        
        <?= $message ?>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Paket</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT b.*, p.nama_paket FROM booking b JOIN paket_foto p ON b.id_paket = p.id_paket ORDER BY b.id_booking DESC";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>#{$row['id_booking']}</td>";
                            echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_paket']) . "</td>";
                            echo "<td>" . date('d M Y', strtotime($row['tanggal_booking'])) . "</td>";
                            echo "<td>" . htmlspecialchars($row['lokasi']) . "</td>";
                            echo "<td>{$row['status']}</td>";
                            echo "<td>
                                    <a href='edit_booking.php?id={$row['id_booking']}' class='btn' style='padding: 5px 10px; font-size: 0.8rem;'>Ubah Jadwal</a>
                                    <a href='data_booking.php?action=delete&id={$row['id_booking']}' class='btn btn-danger' style='padding: 5px 10px; font-size: 0.8rem;'>Batalkan</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data booking.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Golden Hour Studio. All Rights Reserved.</p>
        <div style="font-size: 0.8rem; margin-top: 10px; color: #ccc;">
            <p>Proyek: Website Booking Jasa Fotografi | Oleh: Dona Virza (24781008) - Manajemen Informatika 4A</p>
            <p>Dosen Pengampu: M.Reza Redo Islami., S.Kom., M.T.I. | Politeknik Negeri Lampung</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
