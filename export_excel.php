<?php
require 'db.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;

if (!isset($_GET['bulan'])) {
    die("Bulan tidak ditemukan.");
}

$bulan = mysqli_real_escape_string($conn, $_GET['bulan']);
$query = mysqli_query($conn, "SELECT * FROM produk_terjual WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'");

$data_per_tanggal = [];
$total_penghasilan = 0;
$produk_total = [];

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

$min_support = 0.3;
$min_confidence = 0.6;
$filtered_items = array_filter($support_item, fn($val) => $val >= $min_support);

$hasil_apriori = [];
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
                'support' => $support,
                'confidence' => $confidence,
                'lift' => $lift
            ];
        }
    }
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Hasil Apriori');

$row = 1;
$sheet->setCellValue("A$row", "Laporan Apriori - Bulan $bulan");
$row++;
$sheet->setCellValue("A$row", "Total Penghasilan");
$sheet->setCellValue("B$row", $total_penghasilan);
$row += 2;

$sheet->setCellValue("A$row", "Barang Terlaris");
$row++;
$sheet->setCellValue("A$row", "Barang");
$sheet->setCellValue("B$row", "Jumlah Terjual");
$startChartRow = $row + 1;
foreach ($produk_total as $produk => $jumlah) {
    $row++;
    $sheet->setCellValue("A$row", $produk);
    $sheet->setCellValue("B$row", $jumlah);
}
$endChartRow = $row;

$row += 2;
$sheet->setCellValue("A$row", "Aturan Apriori");
$row++;
$sheet->setCellValue("A$row", "Rule");
$sheet->setCellValue("B$row", "Support");
$sheet->setCellValue("C$row", "Confidence");
$sheet->setCellValue("D$row", "Lift");
foreach ($hasil_apriori as $rule) {
    $row++;
    $sheet->setCellValue("A$row", $rule['rule']);
    $sheet->setCellValue("B$row", round($rule['support'] * 100, 2) . '%');
    $sheet->setCellValue("C$row", round($rule['confidence'] * 100, 2) . '%');
    $sheet->setCellValue("D$row", round($rule['lift'], 2));
}

// Chart Barang Terlaris
$barLabel = [new DataSeriesValues('String', "'Hasil Apriori'!\$B\$" . ($startChartRow - 1), null, 1)];
$xLabels = [new DataSeriesValues('String', "'Hasil Apriori'!\$A\$$startChartRow:\$A\$$endChartRow", null, count($produk_total))];
$yValues = [new DataSeriesValues('Number', "'Hasil Apriori'!\$B\$$startChartRow:\$B\$$endChartRow", null, count($produk_total))];

$series = new DataSeries(
    DataSeries::TYPE_BARCHART,
    DataSeries::GROUPING_CLUSTERED,
    range(0, count($yValues) - 1),
    $barLabel,
    $xLabels,
    $yValues
);

$plotArea = new PlotArea(null, [$series]);
$legend = new Legend(Legend::POSITION_RIGHT, null, false);
$title = new Title('Grafik Barang Terlaris');
$chart = new Chart('chart1', $title, $legend, $plotArea);
$chart->setTopLeftPosition('F5');
$chart->setBottomRightPosition('M25');
$sheet->addChart($chart);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="laporan_apriori_' . $bulan . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->setIncludeCharts(true);
$writer->save('php://output');
exit;
