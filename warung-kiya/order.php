<?php
include "proses/koneksi.php";
date_default_timezone_set('Asia/Jakarta');
$query = mysqli_query($conn, "SELECT tb_order.*,tb_pembayaran.*,nama, SUM(harga*jumlah) AS total_harga FROM tb_order
    LEFT JOIN tb_user ON tb_user.id_user = tb_order.pelayan
    LEFT JOIN tb_list_order ON tb_list_order.kode_order = tb_order.id_order
    LEFT JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    LEFT JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    GROUP BY id_order ORDER BY waktu_order DESC");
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
                        Daftar Order Transaksi
                    </h5>
                </div>
                <div class="col text-end">
                    <button class="btn text-white px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#ModalTambahUser" style="background-color: var(--primary-emerald); border: none; font-size: 0.85rem; font-weight: 500;">
                        <i class="bi bi-plus-circle"></i> Tambah Order
                    </button>
                </div>
            </div>

            <div class="modal fade" id="ModalTambahUser" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                    <div class="modal-content rounded-3 border-0">
                        <div class="modal-header border-bottom-0">
                            <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Tambah Order Makanan dan Minuman</h1>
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
                                    <div class="col-lg-3">
                                        <div class="form-floating mb-3">
                                            <input type="number" class="form-control" id="pesanan" placeholder="nomor pesanan" name="pesanan" value="<?php echo date('i') . rand(1, 9) ?>" readonly>
                                            <label for="pesanan">No Pesanan</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Pesanan
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-floating mb-3">
                                            <input type="text" class="form-control" id="pelanggan" placeholder="nama pelanggan" name="pelanggan" required>
                                            <label for="pelanggan">Nama Pelanggan</label>
                                            <div class="invalid-feedback text-start">
                                                Masukkan Nama Pelanggan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 px-0 pb-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn text-white rounded-3 px-4" name="input_order_validate" value="1234" style="background-color: var(--primary-emerald);">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>

        <?php
        if (empty($result)) {
            echo "<div class='card-body text-center py-5 text-muted small'>tidak ada data order</div>";
        } else {
            foreach ($result as $row) {
        ?>
                <div class="modal fade" id="ModalEdit<?php echo $row['id_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Edit Order Pelanggan</h1>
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
                                        <div class="col-lg-3">
                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="pesanan" placeholder="nomor pesanan" name="pesanan" required value="<?php echo $row['pesanan'] ?>">
                                                <label for="pesanan">No Pesanan</label>
                                                <div class="invalid-feedback text-start">
                                                    Masukkan Pesanan
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="pelanggan" placeholder="nama pelanggan" name="pelanggan" required value="<?php echo $row['pelanggan'] ?>">
                                                <label for="pelanggan">Nama Pelanggan</label>
                                                <div class="invalid-feedback text-start">
                                                    Masukkan Nama Pelanggan
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 px-0 pb-0">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn text-white rounded-3 px-4" name="edit_order_validate" value="1234" style="background-color: var(--primary-emerald);">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="ModalDelete<?php echo $row['id_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: #DC3545;">Delete Order</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form class="needs-validation" novalidate action="proses/proses_delete_order.php" method="POST">
                                    <input type="hidden" value="<?php echo $row['id_order'] ?>" name="kode_order">
                                    <div class="col-lg-12 mb-3">
                                        Apakah anda yakin ingin menghapus order atas nama <b class="text-dark"><?php echo $row['pelanggan'] ?></b> dengan pesanan nomor <b class="text-dark"><?php echo $row['pesanan'] ?></b>? Tindakan ini tidak dapat dibatalkan.
                                    </div>
                                    <div class="modal-footer border-top-0 px-0 pb-0">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-danger rounded-3 px-4" name="delete_order_validate" value="1234">Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        ?>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="example" style="font-size: 0.88rem;">
                        <thead style="background-color: var(--bg-base); color: var(--primary-emerald);">
                            <tr>
                                <th scope="col" class="py-3 ps-4" style="border-bottom: 1px solid var(--border-green) !important;">Kode Order</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">No Pesanan</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Pelanggan</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Total Harga</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Pelayan</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Status</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Waktu Order</th>
                                <?php if ($hasil['level'] == 1 || $hasil['level'] == 2) { ?>
                                    <th scope="col" class="py-3 pe-4 text-end" style="border-bottom: 1px solid var(--border-green) !important;">Aksi</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($result as $row) {
                            ?>
                                <tr>
                                    <td class="ps-4 fw-semibold text-dark"><?php echo $row['id_order'] ?></td>
                                    <td><span class="badge bg-light text-dark border px-2.5 py-1"><?php echo $row['pesanan'] ?></span></td>
                                    <td class="fw-semibold text-dark"><?php echo $row['pelanggan'] ?></td>
                                    <td class="fw-bold" style="color: var(--primary-emerald);">IDR <?php echo number_format((int) $row['total_harga'], 0, ',', '.') ?></td>
                                    <td><?php echo $row['nama'] ?></td>
                                    <td>
                                        <?php if (!empty($row['id_pembayaran'])) { ?>
                                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1">Sudah Dibayar</span>
                                        <?php } else { ?>
                                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2.5 py-1">Belum Dibayar</span>
                                        <?php } ?>
                                    </td>
                                    <td class="text-muted"><?php echo $row['waktu_order'] ?></td>
                                    <td class="pe-4">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <?php if ($hasil['level'] == 1 || $hasil['level'] == 2) { ?>
                                                <a class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center" href="./?x=orderitem&order=<?php echo $row['id_order'] . "&pesanan=" . $row['pesanan'] . "&pelanggan=" . $row['pelanggan'] ?>" style="width: 32px; height: 32px;" title="Pembayaran"><i class="bi bi-cash-coin text-success"></i></a>
                                            <?php } ?>
                                            <?php if ($hasil['level'] == 1) { ?>
                                                <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center <?php echo (!empty($row['id_pembayaran'])) ? 'disabled opacity-50' : ''; ?>" data-bs-toggle="modal" data-bs-target="#ModalEdit<?php echo $row['id_order'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-pencil-square text-primary"></i></button>
                                                <button class="btn btn-light btn-sm rounded-2 d-flex align-items-center justify-content-center <?php echo (!empty($row['id_pembayaran'])) ? 'disabled opacity-50' : ''; ?>" data-bs-toggle="modal" data-bs-target="#ModalDelete<?php echo $row['id_order'] ?>" style="width: 32px; height: 32px;"><i class="bi bi-trash3 text-danger"></i></button>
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