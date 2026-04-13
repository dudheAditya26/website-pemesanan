<?php
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_kategori_menu");
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}
?>

<div class="col-lg-9 mt-2">
    <div class="card">
        <div class="card-header">
            <div class="row ">
                <div class="col justify-content-start my-2">
                    Halaman Kategori Menu
                </div>
                <div class="col d-flex justify-content-end">
                    <bu class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ModalTambahKat"><i class="bi bi-plus-circle"></i> Tambah Kategori Menu </button>
                </div>
            </div>
            <!-- Modal tambah kategori-->
            <div class="modal fade" id="ModalTambahKat" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Kategori Menu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_input_katmenu.php" method="POST">
                                    <div class="col-lg-12">
                                        <div class="form-floating mb-3">
                                            <select class="form-select" name="jenis_menu" id="">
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
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="input_katmenu_validate" value="1234">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end tambah kategori-->
        </div>
        <?php
        foreach ($result as $row) {
        ?>

            <!-- Modal edit -->
             <div class="modal fade" id="ModalEdit<?php echo $row['id_kat_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Kategori Menu</h1>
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
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" name="input_katmenu_validate" value="1234">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end edit-->

            <!-- Modal delete -->
            <div class="modal fade" id="ModalDelete<?php echo $row['id_kat_menu'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md modal-fullscreen-md-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Delete data kategori menu</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form class="needs-validation" novalidate action="proses/proses_delete_katmenu.php" method="POST">
                            <input type="hidden" value="<?php echo $row['id_kat_menu']?>" name="id_kat_menu">
                                <div class="col-lg-12">
                                    Apakah anda ingin menghapus kategori <b><?php echo $row['kategori_menu']?></b> ?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger" name="delete_kategori_validate" value="1234">Delete</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end delete-->

        <?php
        }
        if (empty($result)) {
            echo "aweuh datana";
        } else {
        ?>
            <!-- tabel kategori menu -->
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="example">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Jenis kategori</th>
                                <th scope="col">Kategori menu</th>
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
                                    <td><?php echo ($row['jenis_menu']==1) ? "Makanan":"Minuman" ?></td>
                                    <td><?php echo $row['kategori_menu'] ?></td>
                                    <td class="d-flex">
                                        <button class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_kat_menu'] ?>"><i class="bi bi-pencil-square"></i></button>
                                        <button class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_kat_menu'] ?>"><i class="bi bi-trash3"></i></button>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- end tabel kategori menu -->
        <?php
        }
        ?>
    </div>
</div>

