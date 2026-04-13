<?php
include "proses/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM tb_list_order
    LEFT JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order 
    LEFT JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    LEFT JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    ORDER BY waktu_order DESC");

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
                    Halaman Dapur
                </div>
            </div>
        </div>
        <?php
        if (empty($result)) {
            echo "tidak ada data menu alias kosong";
        } else {
            foreach ($result as $row) {
        ?>

                <!-- Modal terima -->
                <div class="modal fade" id="terima<?php echo $row['id_list_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Konfirmasi Terima Pesanan</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_terima_orderitem.php" method="POST">
                                    <input type="hidden" name="id_list_order" value="<?php echo $row['id_list_order'] ?>">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="form-floating mb-3">
                                                <select disabled class="form-select" name="menu" id="">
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
                                                <input disabled type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah'] ?>">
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
                                        <button type="submit" class="btn btn-success" name="terima_orderitem_validate" value="1234">Terima</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal end terima-->

                <!-- Modal siap saji -->
                <div class="modal fade" id="siap<?php echo $row['id_list_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Konfirmasi Siap Saji</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_siapsaji_orderitem.php" method="POST">
                                    <input type="hidden" name="id_list_order" value="<?php echo $row['id_list_order'] ?>">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <div class="form-floating mb-3">
                                                <select disabled class="form-select" name="menu" id="">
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
                                                <input disabled type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah'] ?>">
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
                                        <button type="submit" class="btn btn-success" name="siapsaji_orderitem_validate" value="1234">Siap saji</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal end siap saji-->

            <?php
            }
            ?>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="example">
                        <thead>
                            <tr class="text-nowrap">
                                <th scope="col">No</th>
                                <th scope="col">Kode_order</th>
                                <th scope="col">Waktu_order</th>
                                <th scope="col">Menu</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Catatan</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {
                                if ($row['status'] != 2) {
                            ?>
                                    <tr>
                                        <td><?php echo $no++ ?></td>
                                        <td><?php echo $row['kode_order'] ?></td>
                                        <td><?php echo $row['waktu_order'] ?></td>
                                        <td><?php echo $row['nama_menu'] ?></td>
                                        <td><?php echo $row['jumlah'] ?></td>
                                        <td><?php echo $row['catatan'] ?></td>
                                        <td><?php
                                            if ($row['status'] == 1) {
                                                echo "<span class='badge text-bg-warning'>Sedang proses</span>";
                                            } elseif ($row['status'] == 2) {
                                                echo "<span class='badge text-bg-primary'>Siap disajikan</span>";
                                            }


                                            ?></td>
                                        <td>
                                            <div class="d-flex">
                                                <button class="<?php echo (!empty($row['status'])) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-primary btn-sm me-1 text-nowrap"; ?>" data-bs-toggle="modal" data-bs-target="#terima<?php echo $row['id_list_order'] ?>">Diterima</button>

                                                <button class="<?php echo (empty($row['status'])  || $row['status'] != 1) ? "btn btn-secondary btn-sm me-1 disabled" : "btn btn-success btn-sm me-1 text-nowarp"; ?>" data-bs-toggle="modal" data-bs-target="#siap<?php echo $row['id_list_order'] ?>">Siap saji</button>
                                            </div>
                                        </td>
                                    </tr>
                            <?php
                                }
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