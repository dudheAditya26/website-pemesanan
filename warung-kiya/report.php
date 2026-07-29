<?php
include "proses/koneksi.php";

date_default_timezone_set('Asia/Jakarta');
$query = mysqli_query($conn, "SELECT tb_order.*,tb_pembayaran.*,nama, SUM(harga*jumlah) AS total_harga FROM tb_order
    LEFT JOIN tb_user ON tb_user.id_user = tb_order.pelayan
    LEFT JOIN tb_list_order ON tb_list_order.kode_order = tb_order.id_order
    LEFT JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    GROUP BY id_order ORDER BY waktu_order DESC");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

$query_diagram = mysqli_query($conn, "SELECT nama_menu, tb_menu.id_menu, SUM(tb_list_order.jumlah) AS total_jumlah FROM tb_menu 
    LEFT JOIN tb_list_order ON tb_menu.id_menu = tb_list_order.menu
    GROUP BY tb_menu.id_menu
    ORDER BY tb_menu.id_menu ASC");

while ($record_diagram = mysqli_fetch_array($query_diagram)) {
    $result_diagram[] = $record_diagram;
}

$array_menu = array_column($result_diagram, 'nama_menu');
$array_menu_quote = array_map(function ($menu) {
    return "'" . $menu . "'";
}, $array_menu);
$string_menu = implode(",", $array_menu_quote);
$array_jumlah_pesanan = array_column($result_diagram, 'total_jumlah');
$string_jumlah_pesanan = implode(",", $array_jumlah_pesanan);


// Laporan Mingguan
$query_mingguan = mysqli_query($conn, "SELECT tb_menu.nama_menu,YEAR(tb_order.waktu_order) AS tahun,MONTH(tb_order.waktu_order) AS bulan, WEEK(tb_order.waktu_order, 3) - WEEK(DATE_SUB(tb_order.waktu_order, INTERVAL DAYOFMONTH(tb_order.waktu_order)-1 DAY), 3) + 1 AS minggu_ke, SUM(tb_list_order.jumlah) AS total_jumlah, SUM(tb_list_order.jumlah * tb_menu.harga) AS total_uang FROM tb_list_order
    JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order
    JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    GROUP BY tb_menu.id_menu, tahun, bulan, minggu_ke
    ORDER BY tahun DESC, bulan DESC, minggu_ke DESC, total_jumlah DESC
");

while ($row = mysqli_fetch_assoc($query_mingguan)) {
    $data_mingguan[] = $row;
}

// Laporan Bulanan
$query_bulanan = mysqli_query($conn, "SELECT tb_menu.nama_menu, YEAR(tb_order.waktu_order) AS tahun, MONTH(tb_order.waktu_order) AS bulan, SUM(tb_list_order.jumlah) AS total_jumlah, SUM(tb_list_order.jumlah * tb_menu.harga) AS total_uang FROM tb_list_order
    JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order
    JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    GROUP BY tb_menu.id_menu, tahun, bulan
    ORDER BY tahun DESC, bulan DESC, total_jumlah DESC
");

while ($row = mysqli_fetch_assoc($query_bulanan)) {
    $data_bulanan[] = $row;
}

// Total pelanggan unik
$query_total_pelanggan = mysqli_query($conn, "SELECT COUNT(DISTINCT pelanggan) AS total_pelanggan
    FROM tb_order
");

// Total jumlah produk terjual dari semua list order
$query_total_produk_terjual = mysqli_query($conn, "SELECT SUM(jumlah) AS total_produk_terjual
    FROM tb_list_order
");

// Total pendapatan semua pesanan (opsional)
$query_total_pendapatan = mysqli_query($conn, "SELECT SUM(tb_list_order.jumlah * tb_menu.harga) AS total_pendapatan
    FROM tb_list_order
    JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
");

$total_pelanggan = mysqli_fetch_assoc($query_total_pelanggan)['total_pelanggan'];
$total_produk_terjual = mysqli_fetch_assoc($query_total_produk_terjual)['total_produk_terjual'];
$total_pendapatan = mysqli_fetch_assoc($query_total_pendapatan)['total_pendapatan'];


?>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            <div class="row ">
                <div class="col justify-content-start my-2">
                    Halaman Laporan Penjualan
                </div>
            </div>
        </div>
        <?php
        if (empty($result)) {
            echo "tidak ada data";
        } else {
            foreach ($result as $row) {
        ?>
            <?php
            }

            ?>

            <!-- nav-->
            <div class="card-body">
                <ul class="nav nav-tabs bg-light mb-3" id="reportTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link  active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab">Semua Laporan</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="weekly-tab" data-bs-toggle="tab" data-bs-target="#weekly" type="button" role="tab">Laporan Mingguan</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab">Laporan Bulanan</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="diagram-tab" data-bs-toggle="tab" data-bs-target="#diagram" type="button" role="tab">Diagram Penjualan</button>
                    </li>


                </ul>
                <div class="tab-content">
                    <!-- all -->
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover text-nowrap" id="example">
                                <thead>
                                    <tr>
                                        <th scope="col">Kode Order</th>
                                        <th scope="col">Waktu Order</th>
                                        <th scope="col">Waktu Bayar</th>
                                        <th scope="col">Pelanggan</th>
                                        <th scope="col">No Pesanan</th>
                                        <th scope="col">Total Harga</th>
                                        <th scope="col">Pelayan</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($result as $row) {
                                    ?>
                                        <tr>
                                            <td><?php echo $row['id_order'] ?></td>
                                            <td><?php echo $row['waktu_order'] ?></td>
                                            <td><?php echo $row['waktu_bayar'] ?></td>
                                            <td><?php echo $row['pelanggan'] ?></td>
                                            <td><?php echo $row['pesanan'] ?></td>
                                            <td>IDR <?php echo number_format((int) $row['total_harga'], 0, ',', '.') ?></td>
                                            <td><?php echo $row['nama'] ?></td>
                                            <td>
                                                <div class="d-flex">
                                                    <a class="btn btn-success btn-sm me-1" href="./?x=viewitem&order=<?php echo $row['id_order'] . "&pesanan=" . $row['pesanan'] . "&pelanggan=" . $row['pelanggan'] ?>"><i class="bi bi-eye"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Mingguan -->
                    <div class="tab-pane fade" id="weekly" role="tabpanel">
                        <div class="table-responsive">
                            <div class="row mt-3 me-1 ms-1">
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input disabled type="text" class="form-control" id="kodeOrder" value="<?php echo $total_pelanggan; ?>">
                                        <label>Total Pelanggan</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input disabled type="text" class="form-control" id="pesanan" value="<?php echo $total_produk_terjual; ?>">
                                        <label>Total Produk Terjual</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input disabled type="text" class="form-control" id="pelanggan" value="IDR <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>">
                                        <label>Total Pendapatan</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <select id="filterMingguan" class="form-select mb-3">
                                        <option value="">Pilih Minggu Cetak</option>
                                        <?php
                                        // Ambil daftar minggu unik dari data_mingguan
                                        $minggu_terdaftar = [];
                                        foreach ($data_mingguan as $row) {
                                            $key = $row['tahun'] . '-' . $row['bulan'] . '-' . $row['minggu_ke'];
                                            if (!in_array($key, $minggu_terdaftar)) {
                                                echo "<option value='$key'>Minggu ke-" . $row['minggu_ke'] . " (" . date("F", mktime(0, 0, 0, $row['bulan'], 10)) . " " . $row['tahun'] . ")</option>";
                                                $minggu_terdaftar[] = $key;
                                            }
                                        }
                                        ?>
                                    </select>
                                    <button onclick="printReceipt('mingguan')" class="btn btn-primary" style="float: right;"><i class="bi bi-printer"></i> Cetak Struk Mingguan</button>
                                </div>
                            </div>

                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Minggu Ke</th>
                                        <th>Bulan</th>
                                        <th>Tahun</th>
                                        <th>Nama Menu</th>
                                        <th>Jumlah Terjual</th>
                                        <th>Total Uang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data_mingguan)) {
                                        foreach ($data_mingguan as $row) { ?>
                                            <tr>
                                                <td><?php echo $row['minggu_ke']; ?></td>
                                                <td><?php echo date("F", mktime(0, 0, 0, $row['bulan'], 10)); ?></td>
                                                <td><?php echo $row['tahun']; ?></td>
                                                <td><?php echo $row['nama_menu']; ?></td>
                                                <td><?php echo $row['total_jumlah']; ?></td>
                                                <td>IDR <?php echo number_format($row['total_uang'], 0, ',', '.'); ?></td>
                                            </tr>
                                    <?php }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center'>Tidak ada data mingguan</td></tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Bulanan -->
                    <div class="tab-pane fade" id="monthly" role="tabpanel">
                        <div class="table-responsive">
                            <div class="row mt-3 me-1 ms-1">
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input disabled type="text" class="form-control" id="kodeOrder" value="<?php echo $total_pelanggan; ?>">
                                        <label>Total Pelanggan</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input disabled type="text" class="form-control" id="pesanan" value="<?php echo $total_produk_terjual; ?>">
                                        <label>Total Produk Terjual</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input disabled type="text" class="form-control" id="pelanggan" value="IDR <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>">
                                        <label>Total Pendapatan</label>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <select id="filterBulanan" class="form-select mb-3">
                                        <option value="">Pilih Bulan Cetak</option>
                                        <?php
                                        $bulan_terdaftar = [];
                                        foreach ($data_bulanan as $row) {
                                            $key = $row['tahun'] . '-' . $row['bulan'];
                                            if (!in_array($key, $bulan_terdaftar)) {
                                                echo "<option value='$key'>" . date("F", mktime(0, 0, 0, $row['bulan'], 10)) . " " . $row['tahun'] . "</option>";
                                                $bulan_terdaftar[] = $key;
                                            }
                                        }
                                        ?>
                                    </select>
                                    <button onclick="printReceipt('bulanan')" class="btn btn-primary" style="float: right;"><i class="bi bi-printer"></i> Cetak Struk Bulanan</button>
                                </div>
                            </div>

                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Bulan</th>
                                        <th>Tahun</th>
                                        <th>Nama Menu</th>
                                        <th>Jumlah Terjual</th>
                                        <th>Total Uang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($data_bulanan)) {
                                        foreach ($data_bulanan as $row) { ?>
                                            <tr>
                                                <td><?php echo date("F", mktime(0, 0, 0, $row['bulan'], 10)); ?></td>
                                                <td><?php echo $row['tahun']; ?></td>
                                                <td><?php echo $row['nama_menu']; ?></td>
                                                <td><?php echo $row['total_jumlah']; ?></td>
                                                <td>IDR <?php echo number_format($row['total_uang'], 0, ',', '.'); ?></td>
                                            </tr>
                                    <?php }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center'>Tidak ada data bulanan</td></tr>";
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <!-- Diagram-->
                    <div class="tab-pane fade" id="diagram" role="tabpanel">
                        <div class="text-center">
                            <div class="card border-0 bg-light rounded">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <div>
                                            <canvas id="myChart"></canvas>
                                        </div>

                                        <script>
                                            const ctx = document.getElementById('myChart');

                                            new Chart(ctx, {
                                                type: 'line',
                                                data: {
                                                    labels: [<?php echo $string_menu ?>],
                                                    datasets: [{
                                                        label: 'Diagram Penjualan',
                                                        data: [<?php echo $string_jumlah_pesanan ?>],
                                                        borderWidth: 3,
                                                        borderColor: ['rgb(25, 135, 84)'],
                                                        backgroundColor: ['rgba(25, 135, 84, 0.5)']
                                                    }]
                                                },
                                                options: {
                                                    scales: {
                                                        y: {
                                                            beginAtZero: true,
                                                        }
                                                    }
                                                }
                                            });
                                        </script>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end -->

            <?php } ?>
            </div>
    </div>

    <script>
        function goToPage(pageId) {
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            document.getElementById(pageId).classList.add('active');
        }
    </script>

    <style>
        /* Tab default (belum aktif) */
        .nav-tabs .nav-link {
            color: black !important;
            /* Teks hitam */
            background-color: #f8f9fa !important;
            /* Warna latar belakang terang (sesuai bg-light) */
        }

        /* Hover pada tab yang belum aktif */
        .nav-tabs .nav-link:not(.active):hover {
            background-color: #e0e0e0 !important;
            /* abu-abu saat hover */
            color: black !important;
        }

        /* Tab aktif (dipilih) */
        .nav-tabs .nav-link.active {
            background-color: #198754 !important;
            color: white !important;
            border-color: green green white !important;
        }

        .page {
            display: none;
        }

        .active {
            display: block;
        }

        button {
            padding: 15px 30px;
            margin-top: 20px;
            font-size: 16px;
            cursor: pointer;
            background-color: #198754;
            /* Hijau sukses */
            color: white;
            border: none;
            border-radius: 12px;
            /* Membuat sudut melengkung */
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        /* Efek hover untuk tombol */
        button:hover {
            background-color: rgb(22, 124, 77);
            /* Hijau gelap saat hover */
            transform: scale(1.05);
            /* Memperbesar tombol sedikit saat hover */
        }

        /* Efek saat tombol ditekan */
        button:active {
            background-color: rgb(17, 104, 63);
            /* Hijau lebih gelap saat aktif */
            transform: scale(0.98);
            /* Menyusut sedikit saat tombol ditekan */
        }

        .navigation {
            margin-top: 30px;
        }
    </style>

    <script>
        function printReceipt(type) {
            if (type === 'mingguan') {
                const value = document.getElementById("filterMingguan").value;
                if (value === "") {
                    alert("Pilih minggunya terlebih dahulu!");
                    return;
                }
                window.open("proses/cetak_struk_mingguan.php?filter=" + value, "_blank");
            } else if (type === 'bulanan') {
                const value = document.getElementById("filterBulanan").value;
                if (value === "") {
                    alert("Pilih bulannya terlebih dahulu!");
                    return;
                }
                window.open("proses/cetak_struk_bulanan.php?filter=" + value, "_blank");
            }
        }
    </script>