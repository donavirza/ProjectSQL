<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once 'config.php';

$message = "";

if (isset($_GET['id'])) {
    $id_paket = $_GET['id'];
    $query = "SELECT * FROM paket_foto WHERE id_paket = '$id_paket'";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        die("Data paket tidak ditemukan.");
    }
} else {
    header("Location: admin_paket.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama_paket'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $update_query = "UPDATE paket_foto SET nama_paket = '$nama', harga = '$harga', deskripsi = '$deskripsi' WHERE id_paket = '$id_paket'";
    
    if (mysqli_query($conn, $update_query)) {
        $message = "<div class='alert alert-success'>Data paket berhasil diubah! <a href='admin_paket.php'>Kembali ke Kelola Paket</a></div>";
        $data['nama_paket'] = $nama;
        $data['harga'] = $harga;
        $data['deskripsi'] = $deskripsi;
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="logo" style="margin-bottom: 2rem;">Admin <span>Panel</span></div>
            <ul>
                <li><a href="admin.php">Dashboard</a></li>
                <li><a href="admin_paket.php" class="active">Kelola Paket</a></li>
                <li><a href="admin_data_booking.php">Data Booking</a></li>
                <li><a href="logout.php" style="color: #d9534f;">Logout</a></li>
                <li><a href="index.php" style="margin-top: 2rem; color: #888;">&larr; Ke Website Utama</a></li>
            </ul>
        </aside>

        <main class="main-content">
            <h2>Edit Paket Foto</h2>
            
            <div class="form-container" style="margin: 2rem 0;">
                <?= $message ?>
                <form action="admin_edit_paket.php?id=<?= $id_paket ?>" method="POST">
                    <div class="form-group">
                        <label>Nama Paket</label>
                        <input type="text" name="nama_paket" value="<?= htmlspecialchars($data['nama_paket']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" value="<?= htmlspecialchars($data['harga']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                    </div>
                    <button type="submit" class="btn">Simpan Perubahan</button>
                    <a href="admin_paket.php" class="btn btn-secondary" style="margin-left: 10px;">Batal</a>
                </form>
            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>

