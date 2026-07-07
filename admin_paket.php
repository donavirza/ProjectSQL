<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once 'config.php';

$message = "";

// Handle Delete Paket
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_del = mysqli_real_escape_string($conn, $_GET['id']);
    $del_query = "DELETE FROM paket_foto WHERE id_paket = '$id_del'";
    if (mysqli_query($conn, $del_query)) {
        $message = "<div class='alert alert-success'>Paket berhasil dihapus.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Gagal menghapus paket. (Mungkin paket ini sedang di-booking)</div>";
    }
}

// Handle Add Paket
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_paket'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_paket']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $insert_query = "INSERT INTO paket_foto (nama_paket, harga, deskripsi) VALUES ('$nama', '$harga', '$deskripsi')";
    if (mysqli_query($conn, $insert_query)) {
        $message = "<div class='alert alert-success'>Paket baru berhasil ditambahkan.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Gagal menambahkan paket.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paket - Admin Panel</title>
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
            <h2>Kelola Paket Foto</h2>
            <?= $message ?>

            <div style="display: flex; gap: 2rem; margin-top: 2rem; flex-wrap: wrap;">
                
                <!-- Form Tambah Paket -->
                <div class="form-container" style="flex: 1; min-width: 300px; margin: 0;">
                    <h3>Tambah Paket Baru</h3><br>
                    <form action="admin_paket.php" method="POST">
                        <input type="hidden" name="tambah_paket" value="1">
                        <div class="form-group">
                            <label>Nama Paket</label>
                            <input type="text" name="nama_paket" required>
                        </div>
                        <div class="form-group">
                            <label>Harga (Rp)</label>
                            <input type="number" name="harga" required>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn">Simpan Paket</button>
                    </form>
                </div>

                <!-- Daftar Paket -->
                <div style="flex: 2; min-width: 400px;">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Paket</th>
                                    <th>Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM paket_foto ORDER BY id_paket ASC";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td>{$row['id_paket']}</td>";
                                    echo "<td>" . htmlspecialchars($row['nama_paket']) . "</td>";
                                    echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                                    echo "<td>
                                            <a href='admin_edit_paket.php?id={$row['id_paket']}' class='btn' style='padding: 5px 10px; font-size: 0.8rem;'>Edit</a>
                                            <a href='admin_paket.php?action=delete&id={$row['id_paket']}' class='btn btn-danger' style='padding: 5px 10px; font-size: 0.8rem;' onclick=\"return confirm('Yakin ingin menghapus paket ini?');\">Hapus</a>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
    </div>
    <script src="assets/js/main.js"></script>
</body>
</html>

