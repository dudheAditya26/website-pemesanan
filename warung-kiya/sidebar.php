<div class="col lg-3 ms-2">
    <nav class="navbar navbar-expand-lg bg-light sticky-start rounded border mt-2" style="box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        <link rel="stylesheet" href="assets/css/style.css">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel" style="width:250px">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Warung Kiya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav nav-pills flex-column justify-content-end flex-grow-1">
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo ((isset($_GET['x']) && $_GET['x'] == 'home') || !isset($_GET['x'])) ? 'active link-light' : 'link-dark'; ?>"
                                aria-current="page" href="home"><i class="bi bi-house-door-fill"></i>
                                Dasboard</a>
                        </li>
                        <?php if($hasil['level']==1 || $hasil['level']==2){ ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'menu') ? 'active link-light' : 'link-dark'; ?>"
                                href="menu"><i class="bi bi-basket2-fill"></i>
                                Daftar Menu</a>
                        </li>
                        <?php } ?>
                        <?php if($hasil['level']==1 ){ ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'katmenu') ? 'active link-light' : 'link-dark'; ?>"
                                href="katmenu"><i class="bi bi-tags"></i>
                                Kategori Menu</a>
                        </li>
                        <?php } ?>
                        <?php if($hasil['level']==1 || $hasil['level']==2){ ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'order') ? 'active link-light' : 'link-dark'; ?>"
                                href="order"><i class="bi bi-cart2"></i></i>
                                Order</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'dapur') ? 'active link-light' : 'link-dark'; ?>"
                                href="dapur"><i class="bi bi-fire"></i>
                                Dapur</a>
                        </li>
                        <?php } ?>
                        <?php if($hasil['level']==1){ ?>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'user') ? 'active link-light' : 'link-dark'; ?>"
                                href="user"><i class="bi bi-card-heading"></i></i>
                                Data User</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ps-2 <?php echo (isset($_GET['x']) && $_GET['x'] == 'report') ? 'active link-light' : 'link-dark'; ?>"
                                href="report"><i class="bi bi-file-earmark-medical"></i></i>
                                Laporan</a>
                        </li>
                        </li>
                        
                        <?php } ?>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</div>