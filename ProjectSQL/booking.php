<?php
require_once 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $id_paket = mysqli_real_escape_string($conn, $_POST['id_paket']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal_booking']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);

    // Validasi double-booking
    $cek_tanggal = "SELECT * FROM booking WHERE tanggal_booking = '$tanggal'";
    $hasil_cek = mysqli_query($conn, $cek_tanggal);

    if (mysqli_num_rows($hasil_cek) > 0) {
        $message = "<div class='alert alert-danger'>Maaf, jadwal pada tanggal tersebut sudah penuh (double-booking). Silakan pilih tanggal lain.</div>";
    } else {
        $query = "INSERT INTO booking (nama_pelanggan, no_hp, id_paket, tanggal_booking, lokasi) 
                  VALUES ('$nama', '$no_hp', '$id_paket', '$tanggal', '$lokasi')";
        
        if (mysqli_query($conn, $query)) {
            $message = "<div class='alert alert-success'>Booking berhasil! Silakan cek menu Data Booking.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Ambil paket ID jika dilempar dari halaman paket
$selected_paket = isset($_GET['paket_id']) ? $_GET['paket_id'] : '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - Golden Hour Studio</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <div class="logo">Golden <span>Hour</span></div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="paket.php">Paket Foto</a></li>
                <li><a href="booking.php" class="active">Booking</a></li>
                <li><a href="data_booking.php">Data Booking</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Form Booking</h2>
        
        <div class="form-container">
            <?= $message ?>
            <form action="booking.php" method="POST">
                <div class="form-group">
                    <label for="nama_pelanggan">Nama Lengkap</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" required>
                </div>
                
                <div class="form-group">
                    <label for="no_hp">Nomor HP</label>
                    <input type="text" id="no_hp" name="no_hp" required>
                </div>
                
                <div class="form-group">
                    <label for="id_paket">Pilih Paket</label>
                    <select id="id_paket" name="id_paket" required>
                        <option value="">-- Pilih Paket --</option>
                        <?php
                        $q_paket = "SELECT * FROM paket_foto";
                        $r_paket = mysqli_query($conn, $q_paket);
                        while ($row = mysqli_fetch_assoc($r_paket)) {
                            $selected = ($row['id_paket'] == $selected_paket) ? 'selected' : '';
                            echo "<option value='{$row['id_paket']}' $selected>{$row['nama_paket']} - Rp " . number_format($row['harga'], 0, ',', '.') . "</option>";
                        }
                        ?>
                    </select>
                </div>
                

                <div class="form-group">
                    <label for="tanggal_booking">Tanggal Booking</label>
                    <input type="date" id="tanggal_booking" name="tanggal_booking" required>
                </div>
                
                <div class="form-group">
                    <label for="lokasi">Lokasi Pemotretan</label>
                    <textarea id="lokasi" name="lokasi" rows="3" required></textarea>
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Submit Booking</button>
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
