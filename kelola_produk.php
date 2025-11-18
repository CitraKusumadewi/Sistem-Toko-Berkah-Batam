<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

// Tambah / Update
if (isset($_POST['submit'])) {
    $nama_barang = $_POST['nama_barang'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    if ($_POST['mode'] === 'tambah') {
        mysqli_query($conn, "INSERT INTO produk_toko (nama_barang, harga, stok) VALUES ('$nama_barang', '$harga', '$stok')");
    } else {
        $id = $_POST['id'];
        mysqli_query($conn, "UPDATE produk_toko SET nama_barang='$nama_barang', harga='$harga', stok='$stok' WHERE id=$id");
    }
    header("Location: kelola_produk.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM produk_toko WHERE id=$id");
    header("Location: kelola_produk.php");
    exit;
}

// Ambil data
if (isset($_GET['cari']) && $_GET['cari'] !== '') {
    $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
    $produk = mysqli_query($conn, "SELECT * FROM produk_toko WHERE nama_barang LIKE '%$keyword%' OR harga LIKE '%$keyword%' ORDER BY nama_barang ASC");
} else {
    $produk = mysqli_query($conn, "SELECT * FROM produk_toko ORDER BY nama_barang ASC");
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = $_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk_toko WHERE id = $id_edit"));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="style.css">
    <style>
        html, body {
        height: auto;
        max-height: none;
        overflow-y: scroll;
        margin: 0;
        padding: 0;
        }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* === SIDEBAR === */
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
    padding: 10px;
    text-decoration: none;
    color: white;
    border-radius: 6px;
    margin-bottom: 10px;
    font-weight: bold;
    transition: background-color 0.2s ease;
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
    font-weight: bold;
    text-decoration: none;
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

        .form-produk,
        .form-cari {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .form-produk input[type="text"],
        .form-produk input[type="number"],
        .form-cari input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button, .btn-cari, .btn-delete, .btn-edit {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button, .btn-cari {
            background-color: #1363DF;
        }

        button:hover, .btn-cari:hover {
            background-color: #47B5FF;
        }

        .btn-delete {
            background-color: #f44336;
        }

        .btn-delete:hover {
            background-color: #d32f2f;
        }

        .btn-edit {
            background-color: #4CAF50;
        }

        .btn-edit:hover {
            background-color: #45a049;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .top-bar h2 {
            margin: 0;
        }

        .user-info {
            font-weight: bold;
        }

        .table-wrapper {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            overflow-x: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #f9f9f9;
        }

        .notif-stok {
            margin-bottom: 20px;
        }

        .notif-alert {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .notif-alert.red {
            background-color: #ffebee;
            color: #c62828;
            border-left: 5px solid #c62828;
        }

        .notif-alert.orange {
            background-color: #fff3e0;
            color: #ef6c00;
            border-left: 5px solid #ef6c00;
        }
    td .aksi-btn-group {
    display: flex;
    justify-content: center;
    gap: 6px;
    flex-wrap: wrap;
}

td .btn-edit,
td .btn-delete {
    min-width: 65px;
}

    </style>
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h3>Menu Admin</h3>
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="kelola_produk.php" class="active-link">Kelola Produk</a>
        <a href="transaksi_admin.php">Transaksi</a>
        <a href="perhitungan_apriori.php">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h2>Kelola Produk</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (Admin)</div>
        </div>

        <div class="form-produk">
            <h3><?= $edit_data ? 'Edit Produk' : 'Tambah Produk Baru' ?></h3>
            <form method="post">
                <?php if ($edit_data): ?>
                    <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <?php endif; ?>
                <input type="text" name="nama_barang" placeholder="Nama Barang" required value="<?= $edit_data['nama_barang'] ?? '' ?>">
                <input type="number" name="harga" placeholder="Harga" required value="<?= $edit_data['harga'] ?? '' ?>">
                <input type="number" name="stok" placeholder="Stok" required value="<?= $edit_data['stok'] ?? '' ?>">
                <input type="hidden" name="mode" value="<?= $edit_data ? 'update' : 'tambah' ?>">
                <button type="submit" name="submit"><?= $edit_data ? 'Update' : 'Tambah' ?></button>
                <?php if ($edit_data): ?>
                    <a href="kelola_produk.php" class="btn-delete" style="display:inline-block;">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <form method="get" action="kelola_produk.php" class="form-cari">
            <input type="text" name="cari" placeholder="Cari nama atau harga..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
            <button type="submit" class="btn-cari">Cari</button>
        </form>

        <?php if (isset($_GET['cari']) && $_GET['cari'] !== ''): ?>
            <p>Menampilkan hasil untuk: <strong><?= htmlspecialchars($_GET['cari']) ?></strong></p>
            <br><br>
            <a href="kelola_produk.php" class="btn-delete">Hapus Pencarian</a>
        <?php endif; ?>

        <?php
        // Notifikasi stok
        $notif_habis = mysqli_query($conn, "SELECT * FROM produk_toko WHERE stok = 0");
        $notif_hampir = mysqli_query($conn, "SELECT * FROM produk_toko WHERE stok > 0 AND stok <= 5");

        if (mysqli_num_rows($notif_habis) > 0 || mysqli_num_rows($notif_hampir) > 0) {
            echo '<div class="notif-stok">';
            if (mysqli_num_rows($notif_habis) > 0) {
                echo "<div class='notif-alert red'>⚠️ Produk habis: ";
                while ($row = mysqli_fetch_assoc($notif_habis)) {
                    echo htmlspecialchars($row['nama_barang']) . " | ";
                }
                echo "</div>";
            }
            if (mysqli_num_rows($notif_hampir) > 0) {
                echo "<div class='notif-alert orange'>🔔 Produk hampir habis: ";
                while ($row = mysqli_fetch_assoc($notif_hampir)) {
                    echo htmlspecialchars($row['nama_barang']) . " (" . $row['stok'] . ") | ";
                }
                echo "</div>";
            }
            echo '</div>';
        }
        ?>

        <div class="table-wrapper">
            <table>
                <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Harga (Rp)</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($produk)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td><?= number_format($row['harga']) ?></td>
                        <td><?= $row['stok'] ?></td>
                        <td>
    <div class="aksi-btn-group">
        <a href="?edit=<?= $row['id'] ?>" class="btn-edit">Edit</a>
        <a href="?hapus=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
    </div>
</td>

                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
