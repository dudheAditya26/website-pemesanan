<?php
// session_start();
if (empty($_SESSION['username_warung'])) {
    header('location:login');
}

include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$_SESSION[username_warung]'");
$hasil = mysqli_fetch_array($query);

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WarungKiya - Aplikasi pemesanan dan minuman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body style="background-image: url('assets/img/backgroundpw.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center; background-attachment: fixed; min-height: 100vh; margin: 0; padding: 0;">
    <!-- Header -->
    <?php include "header.php"; ?>
    <!-- End Header -->
    <div class="container-xl" >
        <div class="row mb-5 " >
            <!-- Sidebarr -->
            <?php include "sidebar.php"; ?>
            <!-- End Sidebarr -->
            
            <!-- Content -->
            <?php
            include $page;
            ?>
            <!-- End -->
        </div>
    </div>
    <div class="fixed-bottom text-center bg-light border-top py-2" style="box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
    &copy; 2024 - <?php echo date("Y") ?> WarungKiya
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>

<script>
    (() => {
        'use strict'

        const forms = document.querySelectorAll('.needs-validation')

        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })
    })()
</script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>

<style>
    #example th,
    #example td {
        text-align: left !important;
    }
</style>