<?php
include "proses/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM tb_list_order
    LEFT JOIN tb_order ON tb_order.id_order = tb_list_order.kode_order 
    LEFT JOIN tb_menu ON tb_menu.id_menu = tb_list_order.menu
    LEFT JOIN tb_pembayaran ON tb_pembayaran.id_pembayaran = tb_order.id_order
    ORDER BY waktu_order DESC");

$result = []; // Inisialisasi array untuk menghindari error jika data kosong
while ($record = mysqli_fetch_array($query)) {
    $result[] = $record;
}

$select_menu = mysqli_query($conn, "SELECT id_menu,nama_menu FROM tb_menu");
?>

<div class="col-lg-12 mt-2">
    <div class="card bg-white border rounded-3 shadow-none" style="border-color: var(--border-green) !important;">
        <div class="card-header bg-transparent py-3" style="border-bottom: 1px solid var(--border-green) !important;">
            <div class="row align-items-center">
                <div class="col text-start">
                    <h5 class="fw-bold mb-0" style="letter-spacing: -0.02em; font-size: 1.15rem; color: var(--primary-emerald);">
                        Halaman Monitoring Dapur
                    </h5>
                </div>
            </div>
        </div>

        <?php
        if (empty($result)) {
            echo "<div class='card-body text-center py-5 text-muted small'>Tidak ada data pesanan di dapur (kosong)</div>";
        } else {
            foreach ($result as $row) {
        ?>
                <div class="modal fade" id="terima<?php echo $row['id_list_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Konfirmasi Terima Pesanan</h1>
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
                                                <label for="menu">Menu Makanan/Minuman</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-floating mb-3">
                                                <input disabled type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah'] ?>">
                                                <label for="floatingInput">Jumlah Porsi</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-floating mb-3">
                                                <input disabled type="text" class="form-control" id="floatingInput" placeholder="catatan" name="catatan" value="<?php echo $row['catatan'] ?>">
                                                <label for="floatingKeterangan">Catatan / Request Pelanggan</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 px-0 pb-0">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn text-white rounded-3 px-4" name="terima_orderitem_validate" value="1234" style="background-color: var(--primary-emerald);">Terima & Proses</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="siap<?php echo $row['id_list_order'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
                        <div class="modal-content rounded-3 border-0">
                            <div class="modal-header border-bottom-0">
                                <h1 class="modal-title fs-5 fw-bold" id="exampleModalLabel" style="color: var(--primary-emerald);">Konfirmasi Siap Saji</h1>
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
                                                <label for="menu">Menu Makanan/Minuman</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="form-floating mb-3">
                                                <input disabled type="number" class="form-control" id="floatingInput" placeholder="Jumlah Porsi" name="jumlah" required value="<?php echo $row['jumlah'] ?>">
                                                <label for="floatingInput">Jumlah Porsi</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-floating mb-3">
                                                <input disabled type="text" class="form-control" id="floatingInput" placeholder="catatan" name="catatan" value="<?php echo $row['catatan'] ?>">
                                                <label for="floatingKeterangan">Catatan / Request Pelanggan</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 px-0 pb-0">
                                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success rounded-3 px-4" name="siapsaji_orderitem_validate" value="1234">Selesai Masak</button>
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
                                <th scope="col" class="py-3 ps-4" style="border-bottom: 1px solid var(--border-green) !important; width: 60px;">No</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Kode Order</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Waktu Order</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Menu</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important; width: 80px;">Qty</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important;">Catatan</th>
                                <th scope="col" class="py-3" style="border-bottom: 1px solid var(--border-green) !important; width: 150px;">Status</th>
                                <th scope="col" class="py-3 pe-4 text-end" style="border-bottom: 1px solid var(--border-green) !important; width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($result as $row) {
                                // Menampilkan item yang belum siap disajikan (status != 2)
                                if ($row['status'] != 2) {
                            ?>
                                    <tr>
                                        <td class="ps-4 fw-medium text-secondary"><?php echo $no++ ?></td>
                                        <td class="fw-semibold text-dark"><?php echo $row['kode_order'] ?></td>
                                        <td class="text-muted"><?php echo $row['waktu_order'] ?></td>
                                        <td class="fw-semibold text-dark"><?php echo $row['nama_menu'] ?></td>
                                        <td><span class="badge bg-light text-dark border px-2.5 py-1"><?php echo $row['jumlah'] ?></span></td>
                                        <td class="text-secondary italic"><?php echo (!empty($row['catatan'])) ? htmlspecialchars($row['catatan']) : '-'; ?></td>
                                        <td>
                                            <?php
                                            if ($row['status'] == 1) {
                                                echo "<span class='badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2.5 py-1'>Sedang proses</span>";
                                            } else {
                                                echo "<span class='badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2.5 py-1'>Antrean Baru</span>";
                                            }
                                            ?>
                                        </td>
                                        <td class="pe-4">
                                            <div class="d-flex gap-1 justify-content-end">
                                                <button class="btn btn-sm rounded-2 text-nowrap px-3 py-1.5 <?php echo (!empty($row['status'])) ? 'btn-light text-muted opacity-50 disabled' : 'btn-primary'; ?>" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#terima<?php echo $row['id_list_order'] ?>" 
                                                        style="font-size: 0.8rem; font-weight: 500;">
                                                    Terima
                                                </button>

                                                <button class="btn btn-sm rounded-2 text-nowrap px-3 py-1.5 <?php echo (empty($row['status']) || $row['status'] != 1) ? 'btn-light text-muted opacity-50 disabled' : 'btn-success text-white'; ?>" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#siap<?php echo $row['id_list_order'] ?>" 
                                                        style="<?php echo (!empty($row['status']) && $row['status'] == 1) ? 'background-color: var(--primary-emerald); border: none;' : ''; ?> font-size: 0.8rem; font-weight: 500;">
                                                    Siap Saji
                                                </button>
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