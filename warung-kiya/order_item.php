<?php
include "proses/koneksi.php";

$query = mysqli_query($conn, "SELECT *, SUM(harga*jumlah) AS total_harga, tb_order.waktu_order FROM tb_list_order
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
                    Halaman List Order
                </div>
            </div>

            <!-- Modal tambah item-->
            <div class="modal fade" id="TambahItem" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Menu Makanan dan Minuman</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_orderitem.php" method="POST">
                                <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                <input type="hidden" name="pesanan" value="<?php echo $pesanan ?>">
                                <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                <div class="row">
                                    <div class="col-lg-8">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="menu" id="">
                                                <option selected hidden value="">Pilih Menu</option>
                                                <?php
                                                foreach ($select_menu as $value) {
                                                    echo "<option value=$value[id_menu]>$value[nama_menu]</option>";
                                                }
                                                ?>
                                            </select>
                                            <label for="menu">Masukkan Menu Makanan/Minuman</label>
                                            <div class="invalid-feedback text-start">
                                                Pilih Menu
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3 ">
                                            <input type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah'] ?>">
                                            <label for="floatingInput">Jumlah Porsi</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Jumlah Porsi
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput" placeholder="catatan" name="catatan">
                                            <label for="floatingKeterangan">Catatan</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="input_orderitem_validate" value="1234">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end tambah item-->

        </div>
        <div class="col d-flex ms-2 mt-2 justify-content-start">
            <a href="order" class="btn btn-success"><i class="bi bi-arrow-left"></i> Kembali</a>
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
            <div class="col-lg-3">
                <div class="mb-1">
                    <button onclick="printStruck('strukContent1')" class="<?php echo $row['id_pembayaran'] ?> btn btn-primary "><i class="bi bi-printer"></i> Cetak Struk Pembayaran</button>
                </div>
                <button onclick="printStruck('strukContent2')" class="<?php echo $row['id_pembayaran'] ?> btn btn-primary"><i class="bi bi-printer"></i> Cetak Struk Pesanan</button>
            </div>
        </div>
        <?php
        if (empty($result)) {
            echo "tidak ada data menu alias kosong";
        } else {
            foreach ($result as $row) {
        ?>

                <!-- Modal edit -->
                <div class="modal fade" id="ModalEdit<?php echo $row['id_list_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Menu Makanan dan Minuman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_edit_orderitem.php" method="POST">
                                    <input type="hidden" name="id_list_order" value="<?php echo $row['id_list_order'] ?>">
                                    <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                    <input type="hidden" name="pesanan" value="<?php echo $pesanan ?>">
                                    <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="form-floating mb-3">
                                                <select class="form-select" name="menu" id="">
                                                    <option selected hidden value="">Pilih Menu</option>
                                                    <?php
                                                    foreach ($select_menu as $value) {
                                                        if ($row['menu'] == $value['id_menu']) {
                                                            echo "<option selected value=$value[id_menu]>$value[nama_menu]</option>";
                                                        } else {
                                                            echo "<option value=$value[id_menu]>$value[nama_menu]</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <label for="menu">Masukkan Menu Makanan/Minuman</label>
                                                <div class="invalid-feedback text-start">
                                                    Pilih Menu
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-floating mb-3 ">
                                                <input type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah'] ?>">
                                                <label for="floatingInput">Jumlah Porsi</label>
                                                <div class="invalid-feedback text-start">
                                                    Masukkan Jumlah Porsi
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput" placeholder="catatan" name="catatan" value="<?php echo $row['catatan'] ?>">
                                                <label for="floatingKeterangan">Catatan</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success" name="edit_orderitem_validate" value="1234">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal end edit-->

                <!-- Modal delete -->
                <div class="modal fade" id="ModalDelete<?php echo $row['id_list_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete daftar menu</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_delete_orderitem.php" method="POST">
                                    <input type="hidden" value="<?php echo $row['id_list_order'] ?>" name="id_list_order">
                                    <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                    <input type="hidden" name="pesanan" value="<?php echo $pesanan ?>">
                                    <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                    <div class="col-lg-12">
                                        Apakah anda ingin menghapus menu <b><?php echo $row['nama_menu'] ?></b> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-danger" name="delete_orderitem_validate" value="1234">Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal end delete-->

            <?php
            }

            ?>

            <!-- Modal bayar item-->
            <div class="modal fade" id="BayarItem" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Pembayaran</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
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
                                                    <td>IDR <?php echo number_format($row['harga'], 0, ',', '.') ?></td>
                                                    <td><?php echo $row['jumlah'] ?></td>
                                                    <td><?php echo $row['catatan'] ?></td>
                                                    <td><?php
                                                        if ($row['status'] == 1) {
                                                            echo "<span class='badge text-bg-warning'>Sedang proses</span>";
                                                        } elseif ($row['status'] == 2) {
                                                            echo "<span class='badge text-bg-primary'>Siap disajikan</span>";
                                                        }


                                                        ?></td>
                                                    <td>IDR <?php echo number_format($row['total_harga'], 0, ',', '.') ?></td>
                                                </tr>

                                            <?php
                                                $total += $row['total_harga'];
                                                $ppn = $total * 0.12;
                                                $total_bayar = $total + $ppn;
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="5s" class="fw-bold">Subtotal</td>
                                                <td>IDR <?php echo number_format($total, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="fw-bold">PPN 12%</td>
                                                <td>IDR <?php echo number_format($ppn, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="fw-bold">TOTAL BAYAR</td>
                                                <td class="fw-bold">IDR <?php echo number_format($total_bayar, 0, ',', '.') ?></td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <span class="text-danger ms-2 fs-8 fw-semibold">Apakah anda yakin ingin melakukan pembayaran?</span>
                            <form class="needs-validation" novalidate action="proses/proses_pembayaran.php" method="POST">
                                <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                <input type="hidden" name="pesanan" value="<?php echo $pesanan ?>">
                                <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                <input type="hidden" name="total" value="<?php echo $total ?>">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3 ">
                                            <input type="number" class="form-control" id="floatingInput" placeholder="Nominal Uang" name="uang" required>
                                            <label for="floatingInput">Nominal Uang</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Nominal Uang
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="pembayaran_validate" value="1234">Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end bayar item-->

            <!-- Modal view bayar-->
            <div class="modal fade" id="LihatBayar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Pembayaran</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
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
                                                $ppn = $total * 0.12;
                                                $total_bayar = $total + $ppn;
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="5s" class="fw-bold">Subtotal</td>
                                                <td>IDR <?php echo number_format($total, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="fw-bold">PPN 12%</td>
                                                <td>IDR <?php echo number_format($ppn, 0, ',', '.') ?></td>
                                            </tr>
                                            <tr>
                                                <td colspan="5" class="fw-bold">TOTAL BAYAR</td>
                                                <td class="fw-bold">IDR <?php echo number_format($total_bayar, 0, ',', '.') ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <span class="ms-2 mb-3 fs-8 fw-semibold">Pembayaran :</span>
                            <form class="needs-validation" novalidate action="proses/proses_pembayaran.php" method="POST">
                                <input type="hidden" name="kode_order" value="<?php echo $kode ?>">
                                <input type="hidden" name="pesanan" value="<?php echo $pesanan ?>">
                                <input type="hidden" name="pelanggan" value="<?php echo $pelanggan ?>">
                                <input type="hidden" name="total" value="<?php echo $total ?>">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3 ">
                                            <div class="alert alert-success" role="alert">
                                                Pembayaran Success
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button disabled type="submit" class="btn btn-secondary" name="pembayaran_validate" value="1234">Bayar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal end view bayar-->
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
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total = 0;
                            foreach ($result as $row) {
                            ?>
                                <tr>
                                    <td><?php echo $row['nama_menu'] ?></td>
                                    <td>IDR <?php echo number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td><?php echo $row['jumlah'] ?></td>
                                    <td><?php echo $row['catatan'] ?></td>
                                    <td><?php
                                        if ($row['status'] == 1) {
                                            echo "<span class='badge text-bg-warning'>Sedang proses</span>";
                                        } elseif ($row['status'] == 2) {
                                            echo "<span class='badge text-bg-primary'>Siap disajikan</span>";
                                        }


                                        ?></td>
                                    <td>IDR <?php echo number_format($row['total_harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <div class="d-flex">
                                            <button class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-primary btn-sm me-1"; ?>" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_list_order'] ?>"><i class="bi bi-pencil-square"></i></button>
                                            <button class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-danger btn-sm me-1"; ?>" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_list_order'] ?>"><i class="bi bi-trash3"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $total += $row['total_harga'];
                                $ppn = $total * 0.12;
                                $total_bayar = $total + $ppn;
                            }
                            ?>

                            <tr>
                                <td colspan="5s" class="fw-bold">Subtotal</td>
                                <td>IDR <?php echo number_format($total, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">PPN 12%</td>
                                <td>IDR <?php echo number_format($ppn, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="fw-bold">TOTAL BAYAR</td>
                                <td class="fw-bold">IDR <?php echo number_format($total_bayar, 0, ',', '.') ?></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>
        <?php
        }
        ?>
        <div class="ms-3 mb-3">
            <button class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-secondary disabled" : "btn btn-success"; ?>" data-bs-toggle="modal" data-bs-target="#TambahItem"><i class="bi bi-plus-circle"></i> Tambah</button>
            <button class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-secondary disabled" : "btn btn-primary"; ?>" data-bs-toggle="modal" data-bs-target="#BayarItem"><i class="bi bi-cash-coin"></i> Bayar</button>

        </div>
    </div>
</div>
<!-- Struk Pembayaran -->
<div id="strukContent1" class="d-none">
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
                $kembalian = $nominal - $total_bayar;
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
<!-- end -->
<!-- Struk Pesanan -->
<div id="strukContent2" class="d-none">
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
        <h2>Struk Pesanan Warung Kiya</h2>
        <p>No Pesanan : <?php echo $pesanan ?></p>
        <p>Pelanggan : <?php echo $pelanggan ?></p>

        <table>
            <thead>
                <tr>
                    <th>Menu</th>
                    <th class="text-center">Qty</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($result as $row) {

                ?>
                    <tr>
                        <td><?php echo $row['nama_menu'] ?></td>
                        <td class="text-center"><?php echo $row['jumlah'] ?></td>

                    </tr>
                <?php

                }
                ?>
            </tbody>
            <tr>
                <td colspan="4">
                    <hr style="border-top: 1px dashed #000; margin: 4px 0;">
                </td>
            </tr>

        </table>
    </div>
</div>
<!-- end -->

<script>
    function printStruck(idContent) {
        var strukContent = document.getElementById(idContent).innerHTML;

        var printFrame = document.createElement('iframe');
        printFrame.style.display = 'none';
        document.body.appendChild(printFrame);
        printFrame.contentDocument.write('<html><head><title>Cetak</title></head><body>' + strukContent + '</body></html>');
        printFrame.contentDocument.close();
        printFrame.contentWindow.focus();
        printFrame.contentWindow.print();
        document.body.removeChild(printFrame);
    }
</script>