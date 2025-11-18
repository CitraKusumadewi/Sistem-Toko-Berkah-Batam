<?php
session_start();
include 'db.php';
if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
$nama = $_SESSION['nama'];
$bulan_ini = date('Y-m');
$nama_bulan_tahun = date('F Y');

$q_transaksi = mysqli_query($conn, "SELECT * FROM produk_terjual WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'");
$total_transaksi = mysqli_num_rows($q_transaksi);
$total_terjual = 0;
$total_pendapatan = 0;
$produk_terjual = [];

while ($row = mysqli_fetch_assoc($q_transaksi)) {
    $total_terjual += $row['jumlah'];
    $total_pendapatan += $row['total_harga'];
    $produk = $row['nama_barang'];
    $produk_terjual[$produk] = ($produk_terjual[$produk] ?? 0) + $row['jumlah'];
}

$q_stok = mysqli_query($conn, "SELECT nama_barang, stok FROM produk_toko");
$stok_nama = [];
$stok_jumlah = [];

while ($row = mysqli_fetch_assoc($q_stok)) {
    $stok_nama[] = $row['nama_barang'];
    $stok_jumlah[] = $row['stok'];
}
arsort($produk_terjual);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #DFECF6;
        }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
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
            font-size: 18px;
            margin-bottom: 20px;
        }
        .sidebar a {
            padding: 10px;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .sidebar a.active-link,
        .sidebar a:hover {
            background-color: #1363DF;
        }
        .sidebar .logout-btn {
            margin-top: auto;
            background-color: #1363DF;
            padding: 10px;
            text-align: center;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        .sidebar .logout-btn:hover {
            background-color: #47B5FF;
        }

        .main-content {
            flex: 1;
            padding: 30px 40px;
            background-color: white;
            box-sizing: border-box;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .top-bar h2 {
            font-size: 24px;
        }

        .top-bar .user-info {
            font-weight: bold;
        }

        .dashboard-cards {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1;
            min-width: 200px;
            background-color: #47B5FF;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            color: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .card h4 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .card p {
            font-size: 22px;
            font-weight: bold;
        }

        .charts-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .chart-box {
            flex: 1;
            min-width: 280px;
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .chart-box h3 {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .chart-box iframe {
            border: none;
            width: 100%;
            height: 250px;
        }

        .pie-small {
            max-width: 320px;
        }

        canvas {
            max-width: 100%;
        }

        @media screen and (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                flex-direction: row;
                justify-content: space-around;
            }

            .main-content {
                padding: 20px;
            }

            .charts-row {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <div class="sidebar">
        <h3>Menu Admin</h3>
        <a href="dashboard_admin.php" class="active-link">Dashboard</a>
        <a href="kelola_produk.php">Kelola Produk</a>
        <a href="transaksi_admin.php">Transaksi</a>
        <a href="perhitungan_apriori.php">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h2>Dashboard Admin</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (Admin)</div>
        </div>

        <div class="dashboard-cards">
            <div class="card">
                <h4>Transaksi Bulan Ini</h4>
                <p><?= $total_transaksi ?></p>
            </div>
            <div class="card">
                <h4>Jumlah Terjual</h4>
                <p><?= $total_terjual ?></p>
            </div>
            <div class="card">
                <h4>Total Penghasilan</h4>
                <p>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></p>
            </div>
        </div>

        <div class="charts-row">
            <div class="chart-box" style="flex: 2;">
                <h3>Grafik Produk Terlaris</h3>
                <canvas id="lineChart"></canvas>
            </div>
            <div class="chart-box pie-small">
                <h3>Distribusi Stok Barang</h3>
                <canvas id="pieChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>Kalender Bulan Ini</h3>
                <p><strong><?= $nama_bulan_tahun ?></strong></p>
                <iframe src="https://calendar.google.com/calendar/embed?showTitle=0&showPrint=0&showCalendars=0&wkst=1&hl=id&mode=MONTH"></iframe>
            </div>
        </div>
    </div>
</div>

<script>
    // LINE CHART
    const ctxLine = document.getElementById('lineChart').getContext('2d');
    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_keys(array_slice($produk_terjual, 0, 10))) ?>,
            datasets: [{
                label: 'Jumlah Terjual',
                data: <?= json_encode(array_values(array_slice($produk_terjual, 0, 10))) ?>,
                backgroundColor: 'rgba(19, 99, 223, 0.2)',
                borderColor: '#1363DF',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#1363DF'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // PIE CHART
    const ctxPie = document.getElementById('pieChart').getContext('2d');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: <?= json_encode($stok_nama) ?>,
            datasets: [{
                data: <?= json_encode($stok_jumlah) ?>,
                backgroundColor: [
                    '#FF6B6B', '#FFD93D', '#6BCB77', '#4D96FF',
                    '#D9D7F1', '#FF9F1C', '#00A896', '#B388EB',
                    '#F67280', '#36A2EB'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            return `${label}: ${value} stok`;
                        }
                    }
                },
                legend: { display: false }
            }
        }
    });
</script>

</body>
</html>
