<?php
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_kategori_menu");
$result = []; // Inisialisasi array untuk menghindari error jika data kosong
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}
?>

<div class="col-lg-12 mt-2">
    <div class="card bg-white border rounded-3 shadow-none" style="border-color: var(--border-green) !important;">
        <div class="card-header bg-transparent py-3" style="border-bottom: 1px solid var(--border-green) !important;">
            <div class="row align-items-center">
                <div class="col text-start">
                    <h5 class="fw-bold mb-0" style="letter-spacing: -0.02em; font-size: 1.15rem; color: var(--primary-emerald);">
                        Daftar Kategori Menu
                    </h5>
                </div>
                <div class="col text-end">
                    <button class="btn text-white px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#ModalTambahKat" style="background-color: var(--primary-emerald); border: none; font-size: 0.85rem; font-weight: 500;">
                        <i class="bi bi-plus-circle"></i> Tambah Kategori Menu
                    </button>
                </div>
            </div>

            <div class="modal fade" id="ModalTambahKat" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content rounded-3 border-0">
                        <div class="modal-header border-bottom-0">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Tambah Kategori Menu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_katmenu.php" method="POST">
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                        <select class="form-select" name="jenis_menu" id="" required>
                                            <option value="" selected hidden>Pilih Jenis Menu</option>
                                            <option value="1">Makanan</option>
                                            <option value="2">Minuman</option>
                                        </select>
                                        <label for="floatingInput">Jenis Menu</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan jenis menu
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="floatingInput" placeholder="kategori menu" name="katmenu" required>
                                        <label for="floatingInput">Kategori Menu</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan kategori menu
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 px-0 pb-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn text-white rounded-3 px-4" name="input_katmenu_validate" value="1234" style="background-color: var(--primary-emerald);">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>

        <?php
        foreach ($result as $row) {
        ?>
            <div class="modal fade" id="ModalEdit<?php echo $row['id_kat_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content rounded-3 border-0">
                        <div class="modal-header border-bottom-0">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Edit Kategori Menu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_edit_katmenu.php" method="POST">
                                <input type="hidden" value="<?php echo $row['id_kat_menu'] ?>" name="id_kat_menu">
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                        <select class="form-select" aria-label="Default select example" required name="jenis_menu" id="">
                                            <?php
                                            $data = array("Makanan", "Minuman");
                                            foreach ($data as $key => $value) {
                                                if ($row['jenis_menu'] == $key+1) {
                                                    echo "<option selected value=".($key+1)."> $value</option>";
                                                } else {
                                                    echo "<option value=".($key+1)."> $value</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <label for="floatingInput">Jenis Menu</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan jenis menu
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="floatingInput" placeholder="kategori menu" name="katmenu" required value="<?php echo $row['kategori_menu'] ?>">
                                        <label for="floatingInput">Kategori Menu</label>
                                        <div class="invalid-feedback text-start">
                                            Masukkan kategori menu
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 px-0 pb-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn text-white rounded-3 px-4" name="input_katmenu_validate" value="1234" style="background-color: var(--primary-emerald);">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="ModalDelete<?php echo $row['id_kat_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md modal-fullscreen-md-down">
                    <div class="modal-content rounded-3 border-0">
                        <div class="modal-header border-bottom-0">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: #DC3545;">Delete Kategori</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_delete_katmenu.php" method="POST">
                                <input type="hidden" value="<?php echo $row['id_kat_menu']?>" name="id_kat_menu">
                                <div class="col-lg-12 mb-3">
                                    Apakah anda yakin ingin menghapus kategori <b style="color: #DC3545;"><?php echo $row['kategori_menu']?></b>? Tindakan ini tidak dapat dibatalkan.
                                </div>
                                <div class="modal-footer border-top-0 px-0 pb-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger rounded-3 px-4" name="delete_kategori_validate" value="1234">Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        if (empty($result)) {
            echo "<div class='card-body text-center py-5 text-muted small'>Data kategori kosong.</div>";
        } else {
        ?>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="example" style="font-size: 0.88rem;">
                        <thead style="background-color: var(--bg-base); color: var(--primary-emerald);">
                            <tr>
                                <th scope="col" class="py-3 ps-4" style="border-bottom: 1px solid var(--border-green) !important;">No</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Jenis Kategori</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Kategori Menu</th>
                                <th scope="col" class="py-3 pe-4 text-end" style="border-bottom: 1px solid var(--border-green) !important;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {
                            ?>
                                <tr>
                                    <th scope="row" class="ps-4"><?php echo $no++ ?></th>
                                    <td>
                                        <?php if ($row['jenis_menu'] == 1) { ?>
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1">Makanan</span>
                                        <?php } else { ?>
                                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2.5 py-1">Minuman</span>
                                        <?php } ?>
                                    </td>
                                    <td class="fw-semibold text-dark"><?php echo $row['kategori_menu'] ?></td>
                                    <td class="pe-4">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_kat_menu'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-pencil-square text-primary"></i></button>
                                            <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_kat_menu'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-trash3 text-danger"></i></button>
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