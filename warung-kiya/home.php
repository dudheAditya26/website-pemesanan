<?php
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_menu");
$result = [];
while ($row = mysqli_fetch_array($query)) {
    $result[] = $row;
}
?>

<!-- Carousel Modern Tanpa Shadow Kasar -->
<div id="carouselExampleCaptions" class="carousel slide overflow-hidden rounded-3 border mb-4 shadow-none" data-bs-ride="carousel" style="border-color: var(--border-green) !important;">
    <div class="carousel-indicators mb-2.5">
        <?php
        $slide = 0;
        $buttonSlideSatu = true;
        foreach ($result as $dataSlide) {
            $aktif = ($buttonSlideSatu) ? "active" : "";
            $buttonSlideSatu = false;
        ?>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo $slide ?>" class="<?php echo $aktif ?> rounded-circle" style="width: 6px; height: 6px; margin: 0 3px;"></button>
        <?php
            $slide++;
        }
        ?>
    </div>
    
    <div class="carousel-inner">
        <?php
        $slideSatu = true;
        foreach ($result as $data) {
            $aktif = ($slideSatu) ? "active" : "";
            $slideSatu = false;
        ?>
            <div class="carousel-item <?php echo $aktif ?>">
                <div class="position-relative" style="height: 360px; background-color: #0F251E;">
                    <img src="assets/img/<?php echo $data['foto'] ?>" class="d-block w-100 h-100" style="object-fit: cover; opacity: 0.75;" alt="<?php echo $data['nama_menu'] ?>">
                    <!-- Overlay Gradasi Lembut Menuju Hijau Gelap -->
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 p-md-4 text-white" style="background: linear-gradient(180deg, rgba(15,37,30,0) 0%, rgba(15,37,30,0.85) 100%);">
                        <h4 class="fw-bold mb-1" style="font-size: 1.4rem; letter-spacing: -0.02em;"><?php echo $data['nama_menu'] ?></h4>
                        <p class="text-white-50 mb-0 small w-75 d-none d-md-block" style="font-weight: 400; font-size: 0.85rem;"><?php echo $data['keterangan'] ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon p-2.5 bg-dark bg-opacity-20 rounded-circle" aria-hidden="true" style="background-size: 40%;"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon p-2.5 bg-dark bg-opacity-20 rounded-circle" aria-hidden="true" style="background-size: 40%;"></span>
    </button>
</div>

<!-- Informasi Sambutan Premium Organic -->
<div class="card bg-white border rounded-3 shadow-none">
    <div class="card-body p-4 p-md-4.5">
        <div class="row align-items-center">
            <div class="col-md-9 text-start">
                <h5 class="fw-bold mb-2" style="letter-spacing: -0.02em; font-size: 1.15rem; color: var(--primary-emerald);">
                    WarungKiya
                </h5>
                <p class="mb-0 small lh-base" style="max-width: 680px; font-size: 0.88rem; color: var(--text-muted);">
                    Gunakan platform ini untuk mengelola katalog menu makanan, melacak status pesanan pelanggan secara terpusat, memantau kinerja antrean dapur, hingga mengunduh rangkuman laporan transaksi secara berkala.
                </p>
            </div>
            <div class="col-md-3 text-md-end mt-3 mt-md-0">
                <!-- Status Badge dengan Efek Pulse Lembut -->
                <div class="d-inline-flex align-items-center gap-2 border px-3 py-2 rounded-3" style="border-color: var(--border-green) !important; background-color: var(--bg-base);">
                    <span class="d-inline-block rounded-circle" style="width: 8px; height: 8px; background-color: #10B981;"></span>
                    <span class="fw-semibold" style="font-size: 0.8rem; color: var(--primary-emerald); letter-spacing: -0.01em;">Sistem Aktif</span>
                </div>
            </div>
        </div>
    </div>
</div>