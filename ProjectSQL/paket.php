<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Foto - Golden Hour Studio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <div class="logo">Golden <span>Hour</span></div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="paket.php" class="active">Paket Foto</a></li>
                <li><a href="booking.php">Booking</a></li>
                <li><a href="data_booking.php">Data Booking</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Pilihan Paket Kami</h2>
        
        <div class="packages-grid">
            <?php
            $query = "SELECT * FROM paket_foto ORDER BY id_paket ASC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                    <div class="card">
                        <h3><?= htmlspecialchars($row['nama_paket']) ?></h3>
                        <div class="price">Rp <?= number_format($row['harga'], 0, ',', '.') ?></div>
                        <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                        <a href="booking.php?paket_id=<?= $row['id_paket'] ?>" class="btn">Pilih Paket</a>
                    </div>
            <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%;'>Belum ada paket foto yang tersedia.</p>";
            }
            ?>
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
