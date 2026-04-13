<?php
include "proses/koneksi.php";
date_default_timezone_set('Asia/Jakarta');
$query = mysqli_query($conn, "SELECT tb_order.*,tb_pembayaran.*,nama, SUM(harga*jumlah) AS total_harga FROM tb_order
    LEFT JOIN tb_user ON tb_user.id_user = tb_order.pelayan
    LEFT JOIN tb_list_order ON tb_list_order.kode_order = tb_order.id_order
    LEFT JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    LEFT JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    GROUP BY id_order ORDER BY waktu_order DESC");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

?>
<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            <div class="row ">
                <div class="col justify-content-start my-2">
                    Halaman Order
                </div>
                <div class="col d-flex justify-content-end">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ModalTambahUser"><i class="bi bi-plus-circle"></i> Tambah Order</button>
                </div>
            </div>
            <!-- Modal tambah order-->
            <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Order Makanan dan Minuman</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_order.php" method="POST">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="uploadFoto" name="kode_order" value="<?php echo date('ymdHi') . rand(100, 999) ?>" readonly>
                                            <label for="uploadFoto">Kode Order</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Kode Order
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2">
                                        <div class="form-floating mb-3 ">
                                            <input type="number" class="form-control" id="pesanan" placeholder="nomor pesanan" name="pesanan" value="<?php echo date('i') . rand(1, 9) ?>" readonly>
                                            <label for="pesanan">No Pesanan</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Pesanan
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="form-floating mb-3 ">
                                            <input type="text" class="form-control" id="pelanggan" placeholder="nama pelanggan" name="pelanggan" required>
                                            <label for="pelanggan">Nama Pelanggan</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Nama Pelanggan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="input_order_validate" value="1234">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal end tambah order->
        <?php
        if (empty($result)) {
            echo "tidak ada data";
        } else {
            foreach ($result as $row) {
        ?>

        <-- Modal edit -->
        <div class="modal fade" id="ModalEdit<?php echo $row['id_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Menu Makanan dan Minuman</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="needs-validation" novalidate action="proses/proses_edit_order.php" method="POST">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="uploadFoto" name="kode_order" value="<?php echo $row['id_order'] ?>" readonly>
                                        <label for="uploadFoto">Kode Order</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan Kode Order
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <div class="form-floating mb-3 ">
                                        <input type="number" class="form-control" id="pesanan" placeholder="nomor pesanan" name="pesanan" required value="<?php echo $row['pesanan'] ?>">
                                        <label for="pesanan">No Pesanan</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan Pesanan
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="form-floating mb-3 ">
                                        <input type="text" class="form-control" id="pelanggan" placeholder="nama pelanggan" name="pelanggan" required value="<?php echo $row['pelanggan'] ?>">
                                        <label for="pelanggan">Nama Pelanggan</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan Nama Pelanggan
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success" name="edit_order_validate" value="1234">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal end edit-->

        <!-- Modal delete -->
        <div class="modal fade" id="ModalDelete<?php echo $row['id_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md modal-fullscreen-md-down">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Delete daftar menu</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="needs-validation" novalidate action="proses/proses_delete_order.php" method="POST">
                            <input type="hidden" value="<?php echo $row['id_order'] ?>" name="kode_order">
                            <div class="col-lg-12">
                                Apakah anda ingin menghapus order atas nama <b><?php echo $row['pelanggan'] ?></b> dengan pesanan nomor <b><?php echo $row['pesanan'] ?></b>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-danger" name="delete_order_validate" value="1234">Delete</button>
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

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover text-nowrap" id="example">
                <thead>
                    <tr>
                        <th scope="col">Kode Order</th>
                        <th scope="col">No Pesanan</th>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Total Harga</th>
                        <th scope="col">Pelayan</th>
                        <th scope="col">Status</th>
                        <th scope="col">Waktu Order</th>
                        <?php if ($hasil['level'] == 1 || $hasil['level'] == 2) { ?>
                        <th scope="col">Aksi</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    foreach ($result as $row) {
                    ?>
                        <tr>
                            <td><?php echo $row['id_order'] ?></td>
                            <td><?php echo $row['pesanan'] ?></td>
                            <td><?php echo $row['pelanggan'] ?></td>
                            <td>IDR <?php echo number_format((int) $row['total_harga'], 0, ',', '.') ?></td>
                            <td><?php echo $row['nama'] ?></td>
                            <td><?php echo (!empty($row['id_pembayaran'])) ? "<span class='badge text-bg-success'>Sudah Dibayar</span>" : "<span class='badge text-bg-warning'>Belum Dibayar</span>"; ?></td>
                            <td><?php echo $row['waktu_order'] ?></td>
                            <td>
                                <div class="d-flex">
                                    <?php if ($hasil['level'] == 1 || $hasil['level'] == 2) { ?>
                                        <a class="btn btn-primary btn-sm me-1" href="./?x=orderitem&order=<?php echo $row['id_order'] . "&pesanan=" . $row['pesanan'] . "&pelanggan=" . $row['pelanggan'] ?>"><i class="bi bi-cash-coin"></i></a>
                                    <?php } ?>
                                    <?php if ($hasil['level'] == 1) { ?>
                                        <button class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-primary btn-sm me-1"; ?>" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_order'] ?>"><i class="bi bi-pencil-square"></i></button>
                                        <button class="<?php echo (!empty($row['id_pembayaran'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-danger btn-sm me-1"; ?>" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_order'] ?>"><i class="bi bi-trash3"></i></button>
                                    <?php } ?>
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
<?php
        }
?>
    </div>
</div>