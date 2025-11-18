<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

// Ambil data barang
$barang_data = [];
$produk = mysqli_query($conn, "SELECT nama_barang, harga, stok FROM produk_toko ORDER BY nama_barang ASC");
while ($row = mysqli_fetch_assoc($produk)) {
    $barang_data[$row['nama_barang']] = $row['harga'];
}

// Tambah transaksi (user hanya bisa tambah)
if (isset($_POST['tambah'])) {
    $tanggal = $_POST['tanggal'];
    $nama_barang = $_POST['nama_barang'];
    $harga_satuan = $_POST['harga_satuan'];
    $jumlah = $_POST['jumlah'];
    $total_harga = $harga_satuan * $jumlah;

    $stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM produk_toko WHERE nama_barang='$nama_barang'"))['stok'];
    if ($stok >= $jumlah) {
        mysqli_query($conn, "INSERT INTO produk_terjual (tanggal, nama_barang, harga_satuan, jumlah, total_harga) 
                             VALUES ('$tanggal', '$nama_barang', '$harga_satuan', '$jumlah', '$total_harga')");
        mysqli_query($conn, "UPDATE produk_toko SET stok = stok - $jumlah WHERE nama_barang = '$nama_barang'");
        header("Location: transaksi_user.php"); exit;
    } else {
        echo "<script>alert('Stok tidak mencukupi!');</script>";
    }
}

// Filter transaksi
$filter_bulan = $_GET['bulan'] ?? '';
$urut = ($_GET['urut'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
$query = "SELECT * FROM produk_terjual";
if ($filter_bulan) {
    $bulan = mysqli_real_escape_string($conn, $filter_bulan);
    $query .= " WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
}
# Supaya urutan selalu benar walaupun kolom tanggal masih VARCHAR
$query .= " ORDER BY CAST(tanggal AS DATE) $urut, id $urut";
$data = mysqli_query($conn, $query);

// Notifikasi stok menipis
$notif = mysqli_query($conn, "SELECT nama_barang, stok FROM produk_toko WHERE stok <= 5 ORDER BY stok ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi User</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h3>Menu Karyawan</h3>
        <a href="dashboard_user.php">Dashboard</a>
        <a href="lihat_produk.php">Lihat Produk</a>
        <a href="transaksi_user.php" class="active-link">Transaksi</a>
        <a href="perhitungan_apriori2.php">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h2>Transaksi Penjualan</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (User)</div>
        </div>

        <div class="form-produk">
            <h3>Tambah Transaksi Baru</h3>
            <form method="post">
                <input type="date" name="tanggal" required>
                <input type="text" name="nama_barang" list="listBarang" id="nama_barang" placeholder="Nama Barang" required>
                <datalist id="listBarang">
                    <?php foreach ($barang_data as $barang => $harga): ?>
                        <option value="<?= htmlspecialchars($barang) ?>">
                    <?php endforeach; ?>
                </datalist>
                <input type="hidden" id="dataHarga" value='<?= json_encode($barang_data) ?>'>
                <input type="number" name="harga_satuan" placeholder="Harga Satuan" required>
                <input type="number" name="jumlah" placeholder="Jumlah" required>
                <div class="form-button-group">
                    <button type="submit" name="tambah" class="btn-submit">Tambah</button>
                    <button type="reset" class="btn-reset">Kosongkan</button>
                </div>
            </form>
        </div>

        <?php if (mysqli_num_rows($notif) > 0): ?>
        <div class="alert-box">
            <strong>⚠️ Notifikasi Stok Menipis:</strong>
            <ul>
                <?php while ($row = mysqli_fetch_assoc($notif)): ?>
                    <li><?= htmlspecialchars($row['nama_barang']) ?> - Stok: <?= $row['stok'] ?></li>
                <?php endwhile; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="table-wrapper">
            <h3>Daftar Transaksi</h3>
            <button onclick="toggleFilterPopup()" class="btn-filter">🔍 Filter</button>
            <form method="get" class="filter-popup" id="filterPopup">
                <div class="close-btn" onclick="toggleFilterPopup()">×</div>
                <label for="bulan">Filter Bulan:</label>
                <input type="month" name="bulan" id="bulan" value="<?= htmlspecialchars($filter_bulan) ?>">
                <label for="urut">Urutkan:</label>
                <select name="urut" id="urut">
                    <option value="DESC" <?= ($urut === 'DESC') ? 'selected' : '' ?>>Terbaru</option>
                    <option value="ASC" <?= ($urut === 'ASC') ? 'selected' : '' ?>>Terlama</option>
                </select>
                <button type="submit" class="btn-apply">Terapkan</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= number_format($row['harga_satuan']) ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td><?= number_format($row['total_harga']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('nama_barang').addEventListener('input', function() {
    const harga = JSON.parse(document.getElementById('dataHarga').value);
    this.form.harga_satuan.value = harga[this.value] || '';
});

function toggleFilterPopup() {
    document.getElementById('filterPopup').classList.toggle('active');
}
</script>
</body>
</html>
