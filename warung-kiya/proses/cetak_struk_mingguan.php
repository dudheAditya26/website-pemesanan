<?php
include "koneksi.php";

if (!isset($_GET['filter'])) {
    echo "Filter tidak ditemukan.";
    exit;
}

// Format filter: tahun-bulan-minggu, misal 2025-06-2 (minggu ke-2 bulan Juni 2025)
list($tahun, $bulan, $minggu) = explode('-', $_GET['filter']);

// Mendapatkan nama bulan untuk ditampilkan
$dateObj = DateTime::createFromFormat('!m', $bulan);
$bulan_nama = $dateObj->format('F');

// Query data mingguan dengan perhitungan minggu dalam bulan
$query = mysqli_query($conn, "
    SELECT tb_menu.nama_menu, tb_menu.harga,
        SUM(tb_list_order.jumlah) AS total_jumlah,
        SUM(tb_list_order.jumlah * tb_menu.harga) AS total_uang
    FROM tb_list_order
    JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order
    JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    WHERE YEAR(tb_order.waktu_order) = '$tahun'
      AND MONTH(tb_order.waktu_order) = '$bulan'
      AND (WEEK(tb_order.waktu_order, 3) - WEEK(DATE_SUB(tb_order.waktu_order, INTERVAL DAYOFMONTH(tb_order.waktu_order)-1 DAY), 3) + 1) = '$minggu'
    GROUP BY tb_menu.id_menu
");

$total_semua = 0;
$total_qty = 0;
$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
    $total_semua += $row['total_uang'];
    $total_qty += $row['total_jumlah'];
}

echo "<h2>Warung Kiya</h2>
      <h2>Struk Penjualan Mingguan</h2>
      <p>Minggu ke: $minggu</p>
      <p>Bulan : $bulan_nama $tahun</p>";


echo "<p>Jumlah Terjual: $total_qty produk</p>";

echo "<table>";
echo "<tr>
        <th style='padding-left: 0;'>Menu</th>
        <th style='text-align: right;'>Harga</th>
        <th style='padding-left: 5px;'>Qty</th>
        <th style='padding-left: 5px;'>SubTotal</th>
    </tr>";

echo "<tr>
        <td colspan='4'>
            <hr style='border-top: 1px dashed #000; margin: 0;'>
        </td>
    </tr>";

foreach ($data as $row) {
    $harga_satuan = number_format($row['harga'], 0, ',', '.');
    $subtotal = number_format($row['total_uang'], 0, ',', '.');

    echo "<tr>
        <td>{$row['nama_menu']}</td>
        <td style='text-align: right;'>IDR $harga_satuan</td>
        <td style='padding-left: 10px;'>{$row['total_jumlah']}</td>
        <td style='padding-left: 10px;'>IDR $subtotal</td>
    </tr>";
}

echo "<tr class='border-top'>
    <td colspan='3'><strong>Total</strong></td>
    <td><strong>IDR " . number_format($total_semua, 0, ',', '.') . "</strong></td>
</tr>";
echo "</table>";

echo "<p style='text-align: center; margin-top:10px;'>-- Terima Kasih --</p>
      <p style='text-align: center; margin-top:10px;'>-- Silahkan Datang Kembali --</p>";

echo "
<style>
    body {
        font-family: 'Courier New', Courier, monospace;
        font-size: 11px;
        width: 80mm;
        padding: 10px;
        border: 1px dashed #000;
        color: #000;
        background: #fff;
    }
    h2 {
        text-align: center;
        font-size: 13px;
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        margin-top: 5px;
    }
    th, td {
        padding: 2px 0;
        text-align: left;
    }
    tr.border-top td {
        border-top: 1px dashed #000;
    }
    .total {
        font-weight: bold;
        border-top: 1px dashed #000;
        padding-top: 4px;
        margin-top: 8px;
    }
    @media print {
        body {
            width: 100%;
            margin: 0;
            padding: 0;
        }
    }
</style>
";

?>

<script>
    window.onload = function() {
        window.print();
    };
</script>
 