<?php
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_menu
    LEFT JOIN tb_kategori_menu ON tb_kategori_menu.id_kat_menu = tb_menu.kategori ");
$result = [];
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

$select_kat_menu = mysqli_query($conn, "SELECT id_kat_menu, kategori_menu FROM tb_kategori_menu");
?>
<div class="col-lg-12 mt-2">
    <div class="card bg-white border rounded-3 shadow-none" style="border-color: var(--border-green) !important;">
        <div class="card-header bg-transparent py-3" style="border-bottom: 1px solid var(--border-green) !important;">
            <div class="row align-items-center">
                <div class="col text-start">
                    <h5 class="fw-bold mb-0" style="letter-spacing: -0.02em; font-size: 1.15rem; color: var(--primary-emerald);">
                        Daftar Menu Makanan & Minuman
                    </h5>
                </div>
                <?php if ($hasil['level'] == 1) { ?>
                <div class="col text-end">
                    <button class="btn text-white px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#ModalTambahUser" style="background-color: var(--primary-emerald); border: none; font-size: 0.85rem; font-weight: 500;">
                        <i class="bi bi-plus-circle"></i> Tambah Menu
                    </button>
                </div>
                <?php } ?>
            </div>

            <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                    <div class="modal-content rounded-3 border-0">
                        <div class="modal-header border-bottom-0">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Tambah Menu Makanan dan Minuman</h1>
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
                                        <div class="form-floating mb-3">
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

                                <div class="modal-footer border-top-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn text-white rounded-3 px-4" name="input_menu_validate" value="1234" style="background-color: var(--primary-emerald);">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>

        <?php
        if (empty($result)) {
            echo "<div class='card-body text-center py-5 text-muted small'>tidak ada, data kosong</div>";
        } else {
            foreach ($result as $row) {
        ?>
                <div class="modal fade" id="ModalView<?php echo $row['id_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Detail Menu Makanan dan Minuman</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_input_menu.php" method="POST" enctype="multipart/form-data">
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <div class="overflow-hidden rounded-3 border" style="width: 100%; height: 300px; border-color: var(--border-green) !important;">
                                                <img src="assets/img/<?php echo $row['foto'] ?>" class="w-100 h-100" style="object-fit: cover;">
                                            </div>
                                        </div>
                                        <div class="col-md-8 align-self-start mt-3 mt-md-0">
                                            <strong>
                                                <h2 class="menu-title mb-1 fw-bold" style="font-family: 'Playfair Display', serif; color: var(--primary-emerald);"><?php echo $row['nama_menu'] ?></h2>
                                            </strong>

                                            <hr class="my-2" style="border-color: var(--border-green) !important;">

                                            <div class="mb-3">
                                                <h6 class="fw-semibold text-muted small mb-1">Keterangan</h6>
                                                <p class="small text-dark mb-0"><?php echo !empty($row['keterangan']) ? $row['keterangan'] : '-' ?></p>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="form-floating mb-3">
                                                        <input type="text" class="form-control" id="floatingInput" placeholder="harga" name="harga" required value="<?php echo 'IDR ' . number_format($row['harga'], 0, ',', '.') ?>" disabled>
                                                        <label for="floatingInput">Harga</label>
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
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="floatingInput" placeholder="stok" name="stok" required value="<?php echo $row['stok'] ?>" disabled>
                                                        <label for="floatingInput">Stok</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 mt-3">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                        <a href="order" class="btn text-white rounded-3 px-4" style="background-color: var(--primary-emerald);">Order</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="ModalEdit<?php echo $row['id_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Edit Menu Makanan dan Minuman</h1>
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
                                            <div class="form-floating mb-3">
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

                                    <div class="modal-footer border-top-0">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn text-white rounded-3 px-4" name="input_menu_validate" value="1234" style="background-color: var(--primary-emerald);">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="ModalDelete<?php echo $row['id_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: #DC3545;">Delete Menu</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_delete_menu.php" method="POST">
                                    <input type="hidden" value="<?php echo $row['id_menu'] ?>" name="id_menu">
                                    <input type="hidden" value="<?php echo $row['foto'] ?>" name="foto">
                                    <div class="col-lg-12 mb-3">
                                        Apakah anda yakin ingin menghapus menu <b style="color: #DC3545;"><?php echo $row['nama_menu'] ?></b>? Tindakan ini tidak dapat dibatalkan.
                                    </div>
                                    <div class="modal-footer border-top-0">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-danger rounded-3 px-4" name="input_menu_validate" value="1234">Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
        ?>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="example" style="font-size: 0.88rem;">
                    <thead style="background-color: var(--bg-base); color: var(--primary-emerald);">
                        <tr>
                            <th scope="col" class="py-3 ps-4" style="border-bottom: 1px solid var(--border-green) !important;">No</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Foto Menu</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Nama Menu</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Keterangan</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Jenis Menu</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Kategori</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Harga</th>
                            <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Stok</th>
                            <th scope="col" class="py-3 pe-4" style="border-bottom: 1px solid var(--border-green) !important;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($result as $row) {
                        ?>
                            <tr>
                                <th scope="row" class="ps-4"><?php echo $no++ ?></th>
                                <td class="py-2">
                                    <div class="rounded-3 border overflow-hidden" style="width: 60px; height: 60px; border-color: var(--border-green) !important;">
                                        <img src="assets/img/<?php echo $row['foto'] ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="<?php echo $row['nama_menu'] ?>">
                                    </div>
                                </td>
                                <td class="fw-semibold text-dark"><?php echo $row['nama_menu'] ?></td>
                                <td class="text-muted text-wrap" style="max-width: 200px;"><?php echo !empty($row['keterangan']) ? $row['keterangan'] : '-' ?></td>
                                <td>
                                    <?php if ($row['jenis_menu'] == 1) { ?>
                                        <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1">Makanan</span>
                                    <?php } else { ?>
                                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2.5 py-1">Minuman</span>
                                    <?php } ?>
                                </td>
                                <td><?php echo $row['kategori_menu'] ?></td>
                                <td class="fw-semibold" style="color: var(--primary-emerald);">IDR <?php echo number_format($row['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($row['stok'] > 0) { ?>
                                        <span class="badge bg-light text-dark border px-2 py-1"><?php echo $row['stok'] ?> porsi</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-2 py-1">Habis</span>
                                    <?php } ?>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex gap-1">
                                        <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#ModalView<?php echo $row['id_menu'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-eye text-muted"></i></button>
                                        <?php if ($hasil['level'] == 1) { ?>
                                            <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_menu'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-pencil-square text-primary"></i></button>
                                            <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_menu'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-trash3 text-danger"></i></button>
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
    </div>
</div>