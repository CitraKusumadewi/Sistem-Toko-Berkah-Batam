<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$cari = $_GET['cari'] ?? '';

if (!empty($cari)) {
    $keyword = mysqli_real_escape_string($conn, $cari);
    $produk = mysqli_query($conn, "SELECT * FROM produk_toko WHERE nama_barang LIKE '%$keyword%' OR harga LIKE '%$keyword%' ORDER BY nama_barang ASC");
} else {
    $produk = mysqli_query($conn, "SELECT * FROM produk_toko ORDER BY nama_barang ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lihat Produk - User</title>
    <link rel="stylesheet" href="style3.css">
    <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* === RESET DAN BODY === */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f0f2f5;
}
body, html {
  height: 100%;
}

.dashboard-container {
    display: flex;
    height: 100vh;
}

.main-content {
    flex-grow: 1;
    background: white;
    padding: 30px;
    overflow-y: auto;
}
        .sidebar {
            width: 220px;
            background-color: #06283D;
            color: white;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar h3 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .sidebar a:hover,
        .sidebar .active-link {
            background-color: #1363DF;
        }

        .logout-btn {
            margin-top: auto;
            background-color: #1363DF;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            color: white;
        }

        .logout-btn:hover {
            background-color: #47B5FF;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            background-color: white;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .user-info {
            font-weight: bold;
            color: #333;
        }

        .form-cari {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .form-cari input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn-cari,
        .btn-reset {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            color: white;
            cursor: pointer;
        }

        .btn-cari {
            background-color: #1363DF;
        }

        .btn-reset {
            background-color: #9e9e9e;
            text-decoration: none;
        }

        .btn-cari:hover {
            background-color: #0b52c0;
        }

        .btn-reset:hover {
            background-color: #7e7e7e;
        }

        .note-info {
            font-size: 14px;
            background-color: #fff8e1;
            border-left: 5px solid #ffcc00;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            color: #856404;
        }

        .table-wrapper {
            overflow-x: auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h3>Menu User</h3>
        <a href="dashboard_user.php">Dashboard</a>
        <a href="lihat_produk.php" class="active-link">Lihat Produk</a>
        <a href="transaksi_user.php">Transaksi</a>
        <a href="perhitungan_apriori2.php">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h2>Data Produk</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (User)</div>
        </div>

        <form class="form-cari" method="get">
            <input type="text" name="cari" placeholder="Cari nama barang..." value="<?= htmlspecialchars($cari) ?>">
            <button type="submit" class="btn-cari">Cari</button>
            <?php if (!empty($cari)) : ?>
                <a href="lihat_produk.php" class="btn-reset">🔄 Reset</a>
            <?php endif; ?>
        </form>

        <div class="note-info">
            📌 Harga dapat berubah sewaktu-waktu. Untuk informasi harga terbaru, admin akan melakukan pembaruan secara berkala.
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Harga (Rp)</th>
                    <th>Stok</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($produk)) : ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= number_format($row['harga']) ?></td>
                        <td><?= $row['stok'] ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
