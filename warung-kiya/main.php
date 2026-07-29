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
    <title>WarungKiya - Management Console</title>
    
    <!-- Google Fonts: Plus Jakarta Sans untuk UI Estetik & Modern -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --bg-base: #EAF4EC;          /* DIUBAH: Hijau Mint lembut agar latar belakang tidak putih polos */
            --primary-emerald: #0F4C3A;  /* Hijau Emerald Tua untuk teks utama & elemen profesional */
            --accent-sage: #E2EFE9;      /* Hijau Sage Lembut untuk hover & state aktif */
            --border-green: #D2E4DC;     /* Garis batas tipis bernuansa hijau */
            --text-main: #1C2D27;        /* Teks gelap dengan sedikit sentuhan charcoal-green */
            --text-muted: #5C736A;       /* Teks sekunder abu-hijau */
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-base); /* Menerapkan hijau mint lembut ke seluruh latar belakang */
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Elevasi Kartu Konten Berlatar Putih Bersih agar terlihat kontras di atas background hijau mint */
        .card {
            background-color: #FFFFFF;
            border: 1px solid var(--border-green) !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 12px rgba(15, 76, 58, 0.02) !important;
        }

        /* Form Control Estetik Bernuansa Hijau */
        .form-control, .form-select {
            border-color: var(--border-green);
            background-color: #FFFFFF;
            color: var(--text-main);
            font-size: 0.9rem;
            padding: 0.6rem 0.75rem;
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-emerald);
            box-shadow: 0 0 0 3px rgba(15, 76, 58, 0.1);
            background-color: #FFFFFF;
        }

        /* Desain Scrollbar Bertema Hijau Sage */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: #83dcb1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #63dda2; }
    </style>
</head>

<body>
    <!-- Header Minimalis Estetik -->
    <?php include "header.php"; ?>
    
    <!-- Main Content Wrapper -->
    <div class="container-fluid px-4 px-md-5 my-4 flex-grow-1">
        <div class="row g-4">
            <!-- Sidebar Grid -->
            <div class="col-xl-3 col-lg-4">
                <?php include "sidebar.php"; ?>
            </div>
            
            <!-- Content Grid -->
            <div class="col-xl-9 col-lg-8">
                <?php include $page; ?>
            </div>
        </div>
    </div>
    
    <!-- Footer Berwarna Hijau Lembut -->
    <footer class="text-center py-4 bg-white border-top mt-auto" style="border-color: var(--border-green) !important;">
        <p class="mb-0 small text-muted" style="font-weight: 500;">
            &copy; 2024 - <?php echo date("Y") ?> <span style="color: var(--primary-emerald); font-weight: 600;">WarungKiya</span>. All rights reserved.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>