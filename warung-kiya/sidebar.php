<div class="card border bg-white rounded-3 p-2 shadow-none" style="border-color: var(--border-green) !important;">
    <!-- Mobile Trigger Header -->
    <div class="d-lg-none d-flex justify-content-between align-items-center p-2">
        <span class="fw-semibold small text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px; color: var(--text-muted);">Navigation Menu</span>
        <button class="btn btn-light btn-sm border px-2 py-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" style="border-color: var(--border-green) !important;">
            <i class="bi bi-list" style="color: var(--primary-emerald);"></i>
        </button>
    </div>

    <!-- Container Utama Sidebar -->
    <div class="offcanvas-lg offcanvas-start bg-white w-100" id="offcanvasSidebar" tabindex="-1">
        <div class="offcanvas-header d-lg-none border-bottom p-3" style="border-color: var(--bg-base) !important;">
            <h6 class="offcanvas-title fw-bold" style="color: var(--primary-emerald);">Navigasi Utama</h6>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar"></button>
        </div>
        
        <div class="offcanvas-body flex-column p-1">
            <span class="d-none d-lg-block fw-semibold px-2.5 pt-2 pb-1.5 text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px; color: var(--text-muted);">Workspace</span>
            
            <ul class="nav nav-pills flex-column w-100 gap-1">
                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo ((isset($_GET['x']) && $_GET['x'] == 'home') || !isset($_GET['x'])) ? 'active' : ''; ?>" href="home">
                        <i class="bi bi-columns-gap"></i> <span>Dashboard Utama</span>
                    </a>
                </li>
                
                <!-- Daftar Menu -->
                <?php if($hasil['level']==1 || $hasil['level']==2){ ?>
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo (isset($_GET['x']) && $_GET['x'] == 'menu') ? 'active' : ''; ?>" href="menu">
                        <i class="bi bi-egg-fried"></i> <span>Daftar Menu Kuliner</span>
                    </a>
                </li>
                <?php } ?>
                
                <!-- Kategori Menu -->
                <?php if($hasil['level']==1 ){ ?>
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo (isset($_GET['x']) && $_GET['x'] == 'katmenu') ? 'active' : ''; ?>" href="katmenu">
                        <i class="bi bi-tags"></i> <span>Kategori Menu</span>
                    </a>
                </li>
                <?php } ?>
                
                <!-- Order -->
                <?php if($hasil['level']==1 || $hasil['level']==2){ ?>
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo (isset($_GET['x']) && $_GET['x'] == 'order') ? 'active' : ''; ?>" href="order">
                        <i class="bi bi-receipt-cutoff"></i> <span>Order Pelanggan</span>
                    </a>
                </li>
                
                <!-- Dapur -->
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo (isset($_GET['x']) && $_GET['x'] == 'dapur') ? 'active' : ''; ?>" href="dapur">
                        <i class="bi bi-fire"></i> <span>Monitoring Dapur</span>
                    </a>
                </li>
                <?php } ?>
                
                <!-- Admin Section -->
                <?php if($hasil['level']==1){ ?>
                <span class="fw-semibold px-2.5 pt-3 pb-1.5 text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.5px; color: var(--text-muted);">Internal Control</span>
                
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo (isset($_GET['x']) && $_GET['x'] == 'user') ? 'active' : ''; ?>" href="user">
                        <i class="bi bi-shield-lock"></i> <span>Data Pengguna</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link organic-link <?php echo (isset($_GET['x']) && $_GET['x'] == 'report') ? 'active' : ''; ?>" href="report">
                        <i class="bi bi-bar-chart-line"></i> <span>Laporan Keuangan</span>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</div>

<style>
    .organic-link {
        color: var(--text-main) !important;
        font-size: 0.88rem;
        font-weight: 500;
        padding: 0.65rem 0.8rem !important;
        border-radius: 8px !important;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.15s ease;
    }
    .organic-link i {
        font-size: 1rem;
        color: var(--text-muted);
        transition: all 0.15s ease;
    }
    .organic-link:hover {
        background-color: var(--bg-base) !important;
        color: var(--primary-emerald) !important;
    }
    .organic-link:hover i { color: var(--primary-emerald); }
    
    /* State Aktif Bernuansa Sage Estetik */
    .organic-link.active {
        background-color: var(--accent-sage) !important;
        color: var(--primary-emerald) !important;
        font-weight: 600;
    }
    .organic-link.active i {
        color: var(--primary-emerald) !important;
    }
</style>