<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

$hasil_apriori = [];
$prioritas_stok = [];
$total_penghasilan = 0;
$selected_bulan = '';
$min_support = isset($_GET['min_support']) ? ($_GET['min_support'] / 100) : 0.3;
$min_confidence = isset($_GET['min_confidence']) ? ($_GET['min_confidence'] / 100) : 0.6;
$produk_total = [];

if (isset($_GET['bulan'])) {
    $selected_bulan = $_GET['bulan'];
    $bulan_esc = mysqli_real_escape_string($conn, $selected_bulan);
    $query = mysqli_query($conn, "SELECT * FROM produk_terjual WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_esc'");
    $data_per_tanggal = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $tanggal = $row['tanggal'];
        $barang = $row['nama_barang'];
        $total_penghasilan += $row['total_harga'];

        if (!isset($data_per_tanggal[$tanggal])) {
            $data_per_tanggal[$tanggal] = [];
        }
        $data_per_tanggal[$tanggal][] = $barang;

        $produk_total[$barang] = ($produk_total[$barang] ?? 0) + $row['jumlah'];
    }

    $itemsets = array_values($data_per_tanggal);
    $jumlah_transaksi = count($itemsets);

    $frekuensi_item = [];
    foreach ($itemsets as $transaksi) {
        $unik = array_unique($transaksi);
        foreach ($unik as $item) {
            $frekuensi_item[$item] = ($frekuensi_item[$item] ?? 0) + 1;
        }
    }

    $support_item = [];
    foreach ($frekuensi_item as $item => $count) {
        $support_item[$item] = $count / $jumlah_transaksi;
    }

    $filtered_items = array_filter($support_item, function($val) use ($min_support) {
        return $val >= $min_support;
    });

    foreach ($filtered_items as $item1 => $sup1) {
        foreach ($filtered_items as $item2 => $sup2) {
            if ($item1 === $item2) continue;

            $count_bersama = 0;
            $count_item1 = 0;

            foreach ($itemsets as $transaksi) {
                if (in_array($item1, $transaksi)) {
                    $count_item1++;
                    if (in_array($item2, $transaksi)) {
                        $count_bersama++;
                    }
                }
            }

            $support = $count_bersama / $jumlah_transaksi;
            $confidence = $count_item1 > 0 ? $count_bersama / $count_item1 : 0;
            $lift = $support_item[$item2] > 0 ? $confidence / $support_item[$item2] : 0;

            if ($support >= $min_support && $confidence >= $min_confidence && $lift >= 1) {
                $hasil_apriori[] = [
                    'rule' => "$item1 → $item2",
                    'support' => number_format($support * 100, 2) . '%',
                    'confidence' => number_format($confidence * 100, 2) . '%',
                    'lift' => number_format($lift, 2)
                ];

                $prioritas_stok[$item1] = ($prioritas_stok[$item1] ?? 0) + 1;
                $prioritas_stok[$item2] = ($prioritas_stok[$item2] ?? 0) + 1;
            }
        }
    }

    arsort($prioritas_stok);
    arsort($produk_total);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Apriori</title>
    <link rel="stylesheet" href="style2.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="dashboard-container">
    <div class="sidebar">
        <h3>Menu Karyawan</h3>
        <a href="dashboard_user.php">Dashboard</a>
        <a href="lihat_produk.php">Kelola Produk</a>
        <a href="transaksi_user.php">Transaksi</a>
        <a href="perhitungan_apriori2.php" class="active-link">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h2>Laporan Penjualan (Apriori)</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (User)</div>
        </div>

        <form method="get" class="filter-apriori-form">
    <div class="form-row">
        <label for="bulan">Bulan:</label>
        <input type="month" name="bulan" id="bulan" value="<?= htmlspecialchars($selected_bulan) ?>" required>
    </div>
    <div class="form-row">
        <label for="min_support">Min. Support (%):</label>
        <input type="number" name="min_support" value="<?= $min_support * 100 ?>" min="1" max="100">
    </div>
    <div class="form-row">
        <label for="min_confidence">Min. Confidence (%):</label>
        <input type="number" name="min_confidence" value="<?= $min_confidence * 100 ?>" min="1" max="100">
    </div>
    <div class="form-row">
        <button type="submit" class="btn-submit">Hitung</button>
    </div>
</form>


        <?php if ($selected_bulan): ?>
            <a href="export_excel.php?bulan=<?= $selected_bulan ?>" class="btn-submit" style="background:#007bff;margin-bottom:15px;">📥 Download Excel</a>
        <?php endif; ?>

        <?php if ($selected_bulan): ?>
        <div class="table-wrapper">
            <h4>Total Penghasilan Bulan <?= htmlspecialchars($selected_bulan) ?>:</h4>
            <p><strong>Rp <?= number_format($total_penghasilan, 0, ',', '.') ?></strong></p>

            <h4>Grafik Barang Terlaris:</h4>
            <canvas id="chartLaris" height="130"></canvas>
        <br>
        <h4>Keterangan:</h4>
            <ul>
                <li><strong>Support:</strong> Frekuensi kombinasi item terhadap total transaksi.</li>
                <li><strong>Confidence:</strong> Peluang munculnya item B jika item A dibeli.</li>
                <li><strong>Lift:</strong> Kekuatan hubungan item A dan B. Jika >1 berarti ada asosiasi kuat.</li>
            </ul>
        <br><br>
           
        <br><br>
            <h4>Hasil Apriori:</h4>
            <?php if (empty($hasil_apriori)): ?>
                <p>Tidak ada aturan yang memenuhi threshold.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Aturan</th>
                            <th>Support</th>
                            <th>Confidence</th>
                            <th>Lift</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($hasil_apriori as $rule): ?>
                        <tr>
                            <td><?= htmlspecialchars($rule['rule']) ?></td>
                            <td><?= $rule['support'] ?></td>
                            <td><?= $rule['confidence'] ?></td>
                            <td><?= $rule['lift'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <br><br>
                <h4>Produk Prioritas Penambahan Stok:</h4>
                <br>
                <ul>
                    <?php $top = 0; foreach ($prioritas_stok as $item => $count): if ($top++ >= 5) break; ?>
                        <li><strong><?= htmlspecialchars($item) ?></strong> (muncul dalam <?= $count ?> aturan)</li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
<?php if (!empty($produk_total)): ?>
const ctx = document.getElementById('chartLaris').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_keys(array_slice($produk_total, 0, 10))) ?>,
        datasets: [{
            label: 'Jumlah Terjual',
            data: <?= json_encode(array_values(array_slice($produk_total, 0, 10))) ?>,
            backgroundColor: 'rgba(19, 99, 223, 0.7)',
            borderColor: '#1363DF',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
<?php endif; ?>
</script>
</body>
</html>
