<?php
include "proses/koneksi.php";

$query = mysqli_query($conn, "SELECT *, SUM(harga*jumlah) AS total_harga FROM tb_list_order
    LEFT JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order 
    LEFT JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    LEFT JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    GROUP BY id_list_order
    HAVING tb_list_order.kode_order = $_GET[order]");

$kode = $_GET['order'];
$pesanan = $_GET['pesanan'];
$pelanggan = $_GET['pelanggan'];
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

$select_menu = mysqli_query($conn, "SELECT id_menu,nama_menu FROM tb_menu");
?>
<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            <div class="row">
                <div class="col justify-content-start my-2">
                    Halaman View Item
                </div>
            </div>
        </div>

        <div class="col d-flex ms-2 mt-2 justify-content-start">
            <a href="report" class="btn btn-success"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="row mt-3 me-1 ms-1">
            <div class="col-lg-3">
                <div class="form-floating mb-3">
                    <input disabled type="text" class="form-control" id="kodeOrder" value="<?php echo $kode; ?>">
                    <label>Kode Order</label>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-floating mb-3">
                    <input disabled type="text" class="form-control" id="pesanan" value="<?php echo $pesanan ?>">
                    <label>No Pesanan</label>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="form-floating mb-3">
                    <input disabled type="text" class="form-control" id="pelanggan" value="<?php echo $pelanggan ?>">
                    <label>Pelanggan</label>
                </div>
            </div>
        </div>
        <?php
        if (empty($result)) {
            echo "tidak ada data menu alias kosong";
        } else {
            foreach ($result as $row) {
        ?>

            <?php
            }

            ?>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="text-nowrap">
                                <th scope="col">Menu</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Catatan</th>
                                <th scope="col">Status</th>
                                <th scope="col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($result as $row) {
                            ?>
                                <tr>
                                    <td><?php echo $row['nama_menu'] ?></td>
                                    <td><?php echo number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td><?php echo $row['jumlah'] ?></td>
                                    <td><?php echo $row['catatan'] ?></td>
                                    <td><?php
                                        if ($row['status'] == 1) {
                                            echo "<span class='badge text-bg-warning'>Sedang proses</span>";
                                        } elseif ($row['status'] == 2) {
                                            echo "<span class='badge text-bg-primary'>Siap disajikan</span>";
                                        }


                                        ?></td>
                                    <td><?php echo number_format($row['total_harga'], 0, ',', '.') ?></td>
                                </tr>
                            <?php
                                $total += $row['total_harga'];
                            }
                            ?>
                            <tr>
                                <td colspan="5" class="fw-bold">Total Harga</td>
                                <td class="fw-bold"><?php echo number_format($total, 0, ',', '.') ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <div>
                        <button onclick="printStruck()" class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-primary" : "btn btn-secondary"; ?>"><i class="bi bi-printer"></i> Cetak Struk</button>
                    </div>

                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<div id="strukContent" class="d-none">
    <style>
        #strukstyle {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            width: 80mm;
            padding: 10px;
            border: 1px dashed #000;
            color: #000;
            background: #fff;
        }

        #strukstyle h2 {
            text-align: center;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        #strukstyle p {
            margin: 2px 0;
        }

        #strukstyle table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }


        #strukstyle table th,
        #strukstyle table td {
            text-align: left;
            padding: 3px 5px;
        }

        #strukstyle td:nth-child(2) {
            text-align: right;
            padding-right: 5px;
        }

        #strukstyle td:nth-child(3) {
            text-align: left;
            padding-left: 5px;
        }

        #strukstyle td:nth-child(4) {
            text-align: right;
        }


        #strukstyle table thead {
            border-bottom: 1px dashed #000;
        }

        #strukstyle table tfoot {
            border-top: 1px dashed #000;
            font-weight: bold;
        }

        #strukstyle .text-right {
            text-align: right;
        }

        #strukstyle .text-center {
            text-align: center;
        }
    </style>

    <div id="strukstyle">
        <h2>Struk Pembayaran Warung Kiya</h2>
        <p>Kode Order : <?php echo $kode ?></p>
        <p>No Pesanan : <?php echo $pesanan ?></p>
        <p>Pelanggan : <?php echo $pelanggan ?></p>
        <p>Waktu : <?php echo date('H:i:s d/m/Y', strtotime($result[0]['waktu_order'])) ?></p>

        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="text-right">Harga </th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($result as $row) {

                ?>
                    <tr>
                        <td><?php echo $row['nama_menu'] ?></td>
                        <td class="text-right"><?php echo 'IDR', number_format($row['harga'], 0, ',', '.') ?></td>
                        <td class="text-center"><?php echo $row['jumlah'] ?></td>
                        <td class="text-right"><?php echo 'IDR', number_format($row['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                <?php
                    $total += $row['total_harga'];
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Subtotal</th>
                    <td class="text-right"><?php echo 'IDR' . number_format($total, 0, ',', '.'); ?></td>
                </tr>
                <?php
                $ppn = $total * 0.12;
                $total_bayar = $total + $ppn;
                ?>
                <tr>
                    <th colspan="3">PPN 12%</th>
                    <td class="text-right"><?php echo 'IDR' . number_format($ppn, 0, ',', '.'); ?></td>
                </tr>
                <!-- garis putus -->
                <tr>
                    <td colspan="4">
                        <hr style="border-top: 1px dashed #000; margin: 4px 0;">
                    </td>
                </tr>
                <!-- endgaris -->
                <tr>
                    <td colspan="3"><strong>TOTAL BAYAR</strong></td>
                    <td class="text-right"><strong><?php echo 'IDR' . number_format($total_bayar, 0, ',', '.'); ?></strong></td>
                </tr>
                <!-- garis putus -->
                <tr>
                    <td colspan="4">
                        <hr style="border-top: 1px dashed #000; margin: 4px 0;">
                    </td>
                </tr>
                <!-- end -->
                <?php
                $nominal = $row['nominal_uang'];
                $kembalian = $nominal - $total_bayar ;
                ?>
                <tr>
                    <td colspan="3">Nominal Bayar</td>
                    <td class="text-right"><strong><?php echo 'IDR' . number_format($nominal, 0, ',', '.'); ?></strong></td>
                </tr>
                <tr>
                    <td colspan="3">Kembalian</td>
                    <td class="text-right"><strong><?php echo 'IDR' . number_format($kembalian, 0, ',', '.'); ?></strong></td>
                </tr>


            </tfoot>

        </table>
        <p class="text-center" style="margin-top:10px;">-- Terima Kasih --</p>
        <p class="text-center" style="margin-top:10px;">-- Silahkan Datang Kembali --</p>
    </div>
</div>


<script>
    function printStruck() {
        var strukContent = document.getElementById("strukContent").innerHTML;

        var printFrame = document.createElement('iframe');
        printFrame.style.display = 'none';
        document.body.appendChild(printFrame);
        printFrame.contentDocument.write(strukContent);
        printFrame.contentWindow.print();
        document.body.removeChild(printFrame);
    }
</script>