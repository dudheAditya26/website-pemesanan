<?php
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_menu
    LEFT JOIN tb_kategori_menu ON tb_kategori_menu.id_kat_menu = tb_menu.kategori ");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

$select_kat_menu = mysqli_query($conn, "SELECT id_kat_menu, kategori_menu FROM tb_kategori_menu");
?>
<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            <div class="row ">
                <div class="col justify-content-start my-2">
                    Halaman Menu
                </div>
                <?php if ($hasil['level'] == 1) { ?>
                <div class="col d-flex justify-content-end">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ModalTambahUser"><i class="bi bi-plus-circle"></i> Tambah Menu</button>
                </div>
                <?php } ?>
            </div>
            <!-- Modal tambah menu-->
            <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Menu Makanan dan Minuman</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_menu.php" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="input-group mb-3">
                                            <input type="file" class="form-control py-3" id="uploadFoto" placeholder="Yourname" name="foto" required>
                                            <label class="input-group-text" for="uploadFoto">Masukkan File Foto</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan file foto
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3 ">
                                            <input type="text" class="form-control" id="floatingInput" placeholder="name@example.com" name="nama_menu" required>
                                            <label for="floatingInput">Nama menu</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan nama menu
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="floatingInput" placeholder="Keterangan" name="keterangan">
                                            <label for="floatingKeterangan">Keterangan</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" aria-label="Default select example" name="kat_menu" required>
                                                <option selected hidden value="">Pilih kategori</option>
                                                <?php
                                                foreach ($select_kat_menu as $value) {
                                                    echo "<option value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                }
                                                ?>
                                            </select>
                                            <label for="floatingInput">Kategori Makanan atau Minuman</label>
                                            <div class="invalid-feedback text-start">
                                                pilih kategori Makanan atau Minuman
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="floatingInput" placeholder="harga" name="harga" required>
                                            <label for="floatingInput">Harga</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan harganya
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="floatingInput" placeholder="stok" name="stok" required>
                                            <label for="floatingInput">Stok</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan stokk
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="input_menu_validate" value="1234">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end tambah menu-->
        </div>
        <?php
        if (empty($result)) {
            echo "tidak ada, data kosong";
        } else {
            foreach ($result as $row) {
        ?>
                <!-- Modal view -->
                <div class="modal fade" id="ModalView<?php echo $row['id_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Menu Makanan dan Minuman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_input_menu.php" method="POST" enctype="multipart/form-data">

                                    <!-- Mulai baris untuk gambar dan teks -->
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <div class="card" style="width: 100%; height: 300px; overflow: hidden;">
                                                <img src="assets/img/<?php echo $row['foto'] ?>" class="card-img-top" style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        </div>
                                        <div class="col-md-8 align-self-start">
                                            <strong>
                                                <h2 class="menu-title" style=" font-family: 'Playfair Display', italic;"><?php echo $row['nama_menu'] ?></h2>
                                            </strong>

                                            <hr class="my-2 border border-secondary">

                                            <div>
                                                <h6><strong>Keterangan</strong></h6>
                                                <p><?php echo $row['keterangan'] ?></p>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="floatingInput" placeholder="harga" name="harga" required value="<?php echo 'IDR ' . number_format($row['harga'], 0, ',', '.') ?>" disabled>
                                                        <label for="floatingInput">Harga</label>
                                                        <div class="invalid-feedback text-start">
                                                            Masukkan harganya
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="form-floating mb-3">
                                                        <select class="form-select" aria-label="Default select example" name="kat_menu" disabled>
                                                            <option selected hidden value="">Pilih kategori</option>
                                                            <?php
                                                            foreach ($select_kat_menu as $value) {
                                                                if ($row['kategori'] == $value['id_kat_menu']) {
                                                                    echo "<option selected value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                                } else {
                                                                    echo "<option value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                        <label for="floatingInput">Kategori Makanan atau Minuman</label>
                                                        <div class="invalid-feedback text-start">
                                                            pilih kategori Makanan atau Minuman
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="floatingInput" placeholder="stok" name="stok" required value="<?php echo $row['stok'] ?>" disabled>
                                                        <label for="floatingInput">Stok</label>
                                                        <div class="invalid-feedback text-start">
                                                            Masukkan stokk
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Akhir baris -->

                                    <div class="modal-footer mt-3">
                                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                        <a href="order" class="btn btn-success">Order</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal end view -->


                <!-- Modal edit -->
                <div class="modal fade" id="ModalEdit<?php echo $row['id_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Menu Makanan dan Minuman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_edit_menu.php" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" value="<?php echo $row['id_menu'] ?>" name="id_menu">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="input-group mb-3">
                                                <input type="file" class="form-control py-3" id="uploadFoto" placeholder="Yourname" name="foto" value="<?php echo $row['foto'] ?>">
                                                <label class="input-group-text" for="uploadFoto">Masukkan File Foto</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3 ">
                                                <input type="text" class="form-control" id="floatingInput" placeholder="name@example.com" name="nama_menu" value="<?php echo $row['nama_menu'] ?>" required>
                                                <label for="floatingInput">Nama menu</label>
                                                <div class="invalid-feedback text-start">
                                                    Masukkan nama menu
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="floatingInput" placeholder="Keterangan" name="keterangan" value="<?php echo $row['keterangan'] ?>">
                                                <label for="floatingKeterangan">Keterangan</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="form-floating mb-3">
                                                <select class="form-select" aria-label="Default select example" name="kat_menu" required>
                                                    <option selected hidden value="">Pilih kategori</option>
                                                    <?php
                                                    foreach ($select_kat_menu as $value) {
                                                        if ($row['kategori'] == $value['id_kat_menu']) {
                                                            echo "<option selected value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                        } else {
                                                            echo "<option value=" . $value['id_kat_menu'] . ">$value[kategori_menu]</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <label for="floatingInput">Kategori Makanan atau Minuman</label>
                                                <div class="invalid-feedback text-start">
                                                    pilih kategori Makanan atau Minuman
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="floatingInput" placeholder="harga" name="harga" required value="<?php echo $row['harga'] ?>">
                                                <label for="floatingInput">Harga</label>
                                                <div class="invalid-feedback text-start">
                                                    Masukkan harganya
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="floatingInput" placeholder="stok" name="stok" required value="<?php echo $row['stok'] ?>">
                                                <label for="floatingInput">Stok</label>
                                                <div class="invalid-feedback text-start">
                                                    Masukkan stokk
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success" name="input_menu_validate" value="1234">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Modal end edit-->

                <!-- Modal delete -->
                <div class="modal fade" id="ModalDelete<?php echo $row['id_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Menu Makanan dan Minuman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_delete_menu.php" method="POST">
                                    <input type="hidden" value="<?php echo $row['id_menu'] ?>" name="id_menu">
                                    <input type="hidden" value="<?php echo $row['foto'] ?>" name="foto">
                                    <div class="col-lg-12">
                                        Apakah anda ingin menghapus menu <b><?php echo $row['nama_menu'] ?></b> ?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-danger" name="input_menu_validate" value="1234">Delete</button>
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
                            <tr class="text-nowarp">
                                <th scope="col">No</th>
                                <th scope="col">Foto Menu</th>
                                <th scope="col">Nama Menu</th>
                                <th scope="col">Keterangan</th>
                                <th scope="col">Jenis Menu</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Stok</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {
                            ?>
                                <tr>
                                    <th scope="row"><?php echo $no++ ?></th>
                                    <td>
                                        <div style="width: 90px; height: 90px; overflow: hidden;">
                                            <img src="assets/img/<?php echo $row['foto'] ?>" class="img-thumbnail" style="width: 100%; height: 100%; object-fit: cover;" alt="...">
                                        </div>
                                    </td>
                                    <td><?php echo $row['nama_menu'] ?></td>
                                    <td><?php echo $row['keterangan'] ?></td>
                                    <td><?php echo ($row['jenis_menu'] == 1) ? 'Makanan' : 'Minuman'  ?></td>
                                    <td><?php echo $row['kategori_menu'] ?></td>
                                    <td>IDR <?php echo number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td><?php echo $row['stok'] ?></td>
                                    <td>
                                        <div class="d-flex">
                                            <button class="btn btn-success btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalView<?php echo $row['id_menu'] ?>"><i class="bi bi-eye"></i></button>
                                            <?php if ($hasil['level'] == 1) { ?>
                                                <button class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_menu'] ?>"><i class="bi bi-pencil-square"></i></button>
                                                <button class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_menu'] ?>"><i class="bi bi-trash3"></i></button>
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