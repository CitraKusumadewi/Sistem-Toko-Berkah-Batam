<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_pengguna']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

$hasil_2itemset = [];
$hasil_3itemset = [];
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

    // Hitung support 1-item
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

    // ---------------- Kombinasi 2 Itemset ----------------
    foreach ($support_item as $item1 => $sup1) {
        foreach ($support_item as $item2 => $sup2) {
            if ($item1 >= $item2) continue;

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
            $lift = ($sup2 > 0) ? $confidence / $sup2 : 0;

            if ($support >= $min_support && $confidence >= $min_confidence) {
                $hasil_2itemset[] = [
                    'rule' => "$item1 → $item2",
                    'support' => number_format($support * 100, 2) . '%',
                    'confidence' => number_format($confidence * 100, 2) . '%',
                    'lift' => number_format($lift, 2)
                ];
                // arah sebaliknya
                $confidence2 = $count_bersama / ($frekuensi_item[$item2] ?? 1);
                $lift2 = ($sup1 > 0) ? $confidence2 / $sup1 : 0;
                if ($confidence2 >= $min_confidence) {
                    $hasil_2itemset[] = [
                        'rule' => "$item2 → $item1",
                        'support' => number_format($support * 100, 2) . '%',
                        'confidence' => number_format($confidence2 * 100, 2) . '%',
                        'lift' => number_format($lift2, 2)
                    ];
                }
            }
        }
    }

    // ---------------- Kombinasi 3 Itemset ----------------
    $items = array_keys($support_item);
    for ($i = 0; $i < count($items); $i++) {
        for ($j = $i + 1; $j < count($items); $j++) {
            for ($k = $j + 1; $k < count($items); $k++) {
                $a = $items[$i];
                $b = $items[$j];
                $c = $items[$k];

                $count_bersama = 0;
                foreach ($itemsets as $transaksi) {
                    if (in_array($a, $transaksi) && in_array($b, $transaksi) && in_array($c, $transaksi)) {
                        $count_bersama++;
                    }
                }

                $support = $count_bersama / $jumlah_transaksi;
                if ($support >= $min_support) {
                    // (A,B) -> C
                    $count_ab = 0;
                    foreach ($itemsets as $transaksi) {
                        if (in_array($a, $transaksi) && in_array($b, $transaksi)) {
                            $count_ab++;
                        }
                    }
                    $confidence = $count_ab > 0 ? $count_bersama / $count_ab : 0;
                    $lift = ($support_item[$c] > 0) ? $confidence / $support_item[$c] : 0;
                    if ($confidence >= $min_confidence) {
                        $hasil_3itemset[] = [
                            'rule' => "$a, $b → $c",
                            'support' => number_format($support * 100, 2) . '%',
                            'confidence' => number_format($confidence * 100, 2) . '%',
                            'lift' => number_format($lift, 2)
                        ];
                    }

                    // (A,C) -> B
                    $count_ac = 0;
                    foreach ($itemsets as $transaksi) {
                        if (in_array($a, $transaksi) && in_array($c, $transaksi)) {
                            $count_ac++;
                        }
                    }
                    $confidence = $count_ac > 0 ? $count_bersama / $count_ac : 0;
                    $lift = ($support_item[$b] > 0) ? $confidence / $support_item[$b] : 0;
                    if ($confidence >= $min_confidence) {
                        $hasil_3itemset[] = [
                            'rule' => "$a, $c → $b",
                            'support' => number_format($support * 100, 2) . '%',
                            'confidence' => number_format($confidence * 100, 2) . '%',
                            'lift' => number_format($lift, 2)
                        ];
                    }

                    // (B,C) -> A
                    $count_bc = 0;
                    foreach ($itemsets as $transaksi) {
                        if (in_array($b, $transaksi) && in_array($c, $transaksi)) {
                            $count_bc++;
                        }
                    }
                    $confidence = $count_bc > 0 ? $count_bersama / $count_bc : 0;
                    $lift = ($support_item[$a] > 0) ? $confidence / $support_item[$a] : 0;
                    if ($confidence >= $min_confidence) {
                        $hasil_3itemset[] = [
                            'rule' => "$b, $c → $a",
                            'support' => number_format($support * 100, 2) . '%',
                            'confidence' => number_format($confidence * 100, 2) . '%',
                            'lift' => number_format($lift, 2)
                        ];
                    }
                }
            }
        }
    }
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
        <a href="dashboard_admin.php">Dashboard</a>
        <a href="lihat_produk.php">Lihat Produk</a>
        <a href="transaksi_user.php">Transaksi</a>
        <a href="perhitungan_apriori.php" class="active-link">Laporan</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h2>Laporan Penjualan (Apriori)</h2>
            <div class="user-info">Halo, <?= htmlspecialchars($nama) ?> (Admin)</div>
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
            <canvas id="chartLaris" height="120"></canvas>
            <br><br>

            <h4>Aturan 2-Itemset (A → B)</h4>
            <table>
                <thead>
                    <tr><th>Aturan</th><th>Support</th><th>Confidence</th><th>Lift</th></tr>
                </thead>
                <tbody>
                <?php foreach ($hasil_2itemset as $row): ?>
                    <tr>
                        <td><?= $row['rule'] ?></td>
                        <td><?= $row['support'] ?></td>
                        <td><?= $row['confidence'] ?></td>
                        <td><?= $row['lift'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <br>

            <h4>Aturan 3-Itemset (A, B → C)</h4>
            <table>
                <thead>
                    <tr><th>Aturan</th><th>Support</th><th>Confidence</th><th>Lift</th></tr>
                </thead>
                <tbody>
                <?php foreach ($hasil_3itemset as $row): ?>
                    <tr>
                        <td><?= $row['rule'] ?></td>
                        <td><?= $row['support'] ?></td>
                        <td><?= $row['confidence'] ?></td>
                        <td><?= $row['lift'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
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
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
<?php endif; ?>
</script>
</body>
</html>
