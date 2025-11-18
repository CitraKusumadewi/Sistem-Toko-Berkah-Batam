<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

$barang_data = [];
$produk = mysqli_query($conn, "SELECT nama_barang, harga, stok FROM produk_toko ORDER BY nama_barang ASC");
while ($row = mysqli_fetch_assoc($produk)) {
    $barang_data[$row['nama_barang']] = $row['harga'];
}

// Tambah transaksi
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
        header("Location: transaksi_admin.php"); exit;
    } else {
        echo "<script>alert('Stok tidak mencukupi!');</script>";
    }
}

// Edit transaksi
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $nama_barang = $_POST['nama_barang'];
    $harga_satuan = $_POST['harga_satuan'];
    $jumlah_baru = $_POST['jumlah'];
    $jumlah_lama = mysqli_fetch_assoc(mysqli_query($conn, "SELECT jumlah FROM produk_terjual WHERE id=$id"))['jumlah'];
    $stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stok FROM produk_toko WHERE nama_barang='$nama_barang'"))['stok'];
    $selisih = $jumlah_baru - $jumlah_lama;
    if ($stok >= $selisih) {
        $total_harga = $harga_satuan * $jumlah_baru;
        mysqli_query($conn, "UPDATE produk_terjual 
                             SET tanggal='$tanggal', nama_barang='$nama_barang', harga_satuan='$harga_satuan', jumlah='$jumlah_baru', total_harga='$total_harga' 
                             WHERE id=$id");
        mysqli_query($conn, "UPDATE produk_toko SET stok = stok - $selisih WHERE nama_barang = '$nama_barang'");
        header("Location: transaksi_admin.php"); exit;
    } else {
        echo "<script>alert('Stok tidak mencukupi untuk update!');</script>";
    }
}

// Hapus transaksi
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_barang, jumlah FROM produk_terjual WHERE id = $id"));
    mysqli_query($conn, "UPDATE produk_toko SET stok = stok + {$data['jumlah']} WHERE nama_barang = '{$data['nama_barang']}'");
    mysqli_query($conn, "DELETE FROM produk_terjual WHERE id = $id");
    header("Location: transaksi_admin.php"); exit;
}

// Filter & urutan
$filter_bulan = $_GET['bulan'] ?? '';
$urut = ($_GET['urut'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
$query = "SELECT * FROM produk_terjual";
if ($filter_bulan) {
    $bulan = mysqli_real_escape_string($conn, $filter_bulan);
    $query .= " WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
}
# 👉 CAST agar urutan tanggal tetap benar walaupun kolom VARCHAR
$query .= " ORDER BY CAST(tanggal AS DATE) $urut, id $urut";
$data = mysqli_query($conn, $query);

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk_terjual WHERE id = {$_GET['edit']}"));
}

$notif = mysqli_query($conn, "SELECT nama_barang, stok FROM produk_toko WHERE stok <= 5 ORDER BY stok ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Admin</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h3>Menu Admin</h3>
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="kelola_produk.php">Kelola Produk</a>
        <a href="transaksi_admin.php" class="active-link">Transaksi</a>
        <a href="perhitungan_apriori.php">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h2>Transaksi Penjualan</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (Admin)</div>
        </div>

        <div class="form-produk">
            <h3><?= $edit_data ? 'Edit Transaksi' : 'Tambah Transaksi Baru' ?></h3>
            <form method="post">
                <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
                <input type="date" name="tanggal" required value="<?= $edit_data['tanggal'] ?? '' ?>">
                <input type="text" name="nama_barang" list="listBarang" id="nama_barang" placeholder="Nama Barang" required value="<?= $edit_data['nama_barang'] ?? '' ?>">
                <datalist id="listBarang">
                    <?php foreach ($barang_data as $barang => $harga): ?>
                        <option value="<?= htmlspecialchars($barang) ?>">
                    <?php endforeach; ?>
                </datalist>
                <input type="hidden" id="dataHarga" value='<?= json_encode($barang_data) ?>'>
                <input type="number" name="harga_satuan" placeholder="Harga Satuan" required value="<?= $edit_data['harga_satuan'] ?? '' ?>">
                <input type="number" name="jumlah" placeholder="Jumlah" required value="<?= $edit_data['jumlah'] ?? '' ?>">
                <div class="form-button-group">
                    <button type="submit" name="<?= $edit_data ? 'edit' : 'tambah' ?>" class="btn-submit"><?= $edit_data ? 'Update' : 'Tambah' ?></button>
                    <?php if (!$edit_data): ?><button type="reset" class="btn-reset">Kosongkan</button>
                    <?php else: ?><a href="transaksi_admin.php" class="btn-reset">Batal Edit</a><?php endif; ?>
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
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= $row['nama_barang'] ?></td>
                    <td><?= number_format($row['harga_satuan']) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td><?= number_format($row['total_harga']) ?></td>
                    <td class="aksi-buttons">
                        <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                        <a href="?hapus=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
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
