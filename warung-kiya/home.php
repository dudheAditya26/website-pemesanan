<?php
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_menu");
while ($row = mysqli_fetch_array($query)) {
    $result[] = $row;
}

?>

<div class="col-lg-9 mt-2">
    <!-- carousel -->
    <div id="carouselExampleCaptions" class="carousel slide" style="box-shadow: 0 4px 8px rgba(0,0,0,0.2);" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php
            $slide = 0;
            $buttonSlideSatu = true;
            foreach ($result as $dataSlide) {
                ($buttonSlideSatu) ? $aktif = "active" : $aktif = "";
                $buttonSlideSatu = false;

            ?>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo $slide ?>" class="<?php echo $aktif ?>" aria-current="true" aria-label="Slide <?php echo $slide + 1 ?>"></button>
            <?php
                $slide++;
            }
            ?>
        </div>
        <div class="carousel-inner rounded">
            <?php
            $slideSatu = true;
            foreach ($result as $data) {
                ($slideSatu) ? $aktif = "active" : $aktif = "";
                $slideSatu = false;
            ?>
                <div class="carousel-item <?php echo $aktif ?>">
                    <img src="assets/img/<?php echo $data['foto'] ?>" class="img-fluid w-100" style="height: 300px; width: 1000px; object-fit:cover" alt="...">
                    <div class="carousel-caption d-none d-md-block">
                        <h5><?php echo $data['nama_menu'] ?></h5>
                        <p><?php echo $data['keterangan'] ?></p>
                    </div>
                </div>
            <?php } ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- carousel end -->

    <!-- judul -->
    <div class="card mt-3 bg-light sticky rounded border " style="box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        
        <div class="card-body text-center">
            <h5 class="card-title text-success" style="font-family: 'Playfair Display', serif; font-weight: 700;">WARUNG KIYA - APLIKASI PEMESANAN MAKANAN DAN MINUMAN</h5>

            <hr class="my-2 border border-secondary">

            <p class="card-text">aplikasi makanan makanan dan minuman yang berisi beragam makanan yang pastinya enak enak. Nikmati beragam menu makanan dan minuman favorit anda di website ini. </p>
           
        </div>

    </div>
    <!-- end judul -->

    


</div>