<?php
require_once 'config.php';

$message = "";

if (isset($_GET['id'])) {
    $id_booking = $_GET['id'];
    $query = "SELECT b.*, p.nama_paket FROM booking b JOIN paket_foto p ON b.id_paket = p.id_paket WHERE b.id_booking = '$id_booking'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data booking tidak ditemukan.");
    }
} else {
    header("Location: data_booking.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tanggal_baru = $_POST['tanggal_booking'];
    $lokasi_baru = $_POST['lokasi'];

    // Validasi double-booking untuk tanggal baru
    $cek_tanggal = "SELECT * FROM booking WHERE tanggal_booking = '$tanggal_baru' AND id_booking != '$id_booking'";
    $hasil_cek = mysqli_query($conn, $cek_tanggal);

    if (mysqli_num_rows($hasil_cek) > 0) {
        $message = "<div class='alert alert-danger'>Maaf, jadwal pada tanggal tersebut sudah penuh (double-booking). Silakan pilih tanggal lain.</div>";
    } else {
        $update_query = "UPDATE booking SET tanggal_booking = '$tanggal_baru', lokasi = '$lokasi_baru' WHERE id_booking = '$id_booking'";
        
        if (mysqli_query($conn, $update_query)) {
            $message = "<div class='alert alert-success'>Jadwal booking berhasil diubah! <a href='data_booking.php'>Kembali ke Data Booking</a></div>";
            // Update local variable to reflect changes immediately
            $data['tanggal_booking'] = $tanggal_baru;
            $data['lokasi'] = $lokasi_baru;
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Jadwal Booking - Golden Hour Studio</title>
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
        <h2 class="section-title">Ubah Jadwal & Lokasi</h2>
        
        <div class="form-container">
            <?= $message ?>
            <p><strong>Nama Pelanggan:</strong> <?= htmlspecialchars($data['nama_pelanggan']) ?></p>
            <p><strong>Paket:</strong> <?= htmlspecialchars($data['nama_paket']) ?></p>
            <br>
            <form action="edit_booking.php?id=<?= $id_booking ?>" method="POST">
                <div class="form-group">
                    <label for="tanggal_booking">Tanggal Booking Baru</label>
                    <input type="date" id="tanggal_booking" name="tanggal_booking" value="<?= $data['tanggal_booking'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="lokasi">Lokasi Pemotretan Baru</label>
                    <textarea id="lokasi" name="lokasi" rows="3" required><?= htmlspecialchars($data['lokasi']) ?></textarea>
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Simpan Perubahan</button>
            </form>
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
