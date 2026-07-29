<?php 
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$_SESSION[username_warung]'");
$records = mysqli_fetch_array($query);
?>
<nav class="navbar navbar-expand bg-white sticky-top py-2.5 border-bottom" style="border-color: var(--border-green) !important;">
    <div class="container-fluid px-4 px-md-5">
        
        <!-- Logo Branding Hijau Estetik -->
        <a class="navbar-brand fw-bold m-0 d-flex align-items-center gap-2" href="." style="color: var(--primary-emerald); font-size: 1.2rem; letter-spacing: -0.02em;">
            <i class="bi bi-patch-check-fill" style="color: #10B981;"></i>
            <span>warungkiya<span style="color: #10B981;">.</span></span>
        </a>
        
        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 px-3 py-1.5 rounded-3 border text-dark fw-medium bg-white" 
                       href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.85rem; border-color: var(--border-green) !important; color: var(--text-main) !important;">
                        <i class="bi bi-person-circle" style="color: var(--primary-emerald); font-size: 1rem;"></i>
                        <span><?php echo $hasil['username']; ?></span>
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-end border shadow-sm mt-2 p-1.5 rounded-3" style="width: 220px; border-color: var(--border-green) !important;">
                        <div class="px-2.5 py-2 mb-1 border-bottom" style="border-color: var(--bg-base) !important;">
                            <p class="mb-0 text-muted" style="font-size: 0.75rem;">Signed in as</p>
                            <p class="mb-0 fw-semibold text-truncate" style="font-size: 0.85rem; color: var(--primary-emerald);"><?php echo $hasil['username']; ?></p>
                        </div>
                        <li><a class="dropdown-item py-1.5 rounded-2 small item-green" href="#" data-bs-toggle="modal" data-bs-target="#UbahProfile">Akun Profile</a></li>
                        <li><a class="dropdown-item py-1.5 rounded-2 small item-green" href="#" data-bs-toggle="modal" data-bs-target="#ModalUbahPassword">Keamanan Sandi</a></li>
                        <li><hr class="dropdown-divider my-1.5" style="border-color: var(--bg-base);"></li>
                        <li><a class="dropdown-item py-1.5 rounded-2 small text-danger fw-medium" href="logout">Keluar Aplikasi</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .item-green:hover {
        background-color: var(--accent-sage) !important;
        color: var(--primary-emerald) !important;
    }
</style>

<!-- Modal Ubah Password -->
<div class="modal fade" id="ModalUbahPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border rounded-3 shadow-sm bg-white">
            <div class="modal-header border-0 pt-3.5 px-3.5 pb-0">
                <h6 class="fw-bold m-0" style="color: var(--primary-emerald);">Ubah Sandi Keamanan</h6>
                <button type="button" class="btn-close small" style="font-size: 0.75rem;" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3.5">
                <form class="needs-validation" novalidate action="proses/proses_ubah_password.php" method="POST">
                    <div class="mb-2.5">
                        <label class="form-label small text-muted mb-1">Username / Email</label>
                        <input disabled type="email" class="form-control bg-light border-0 py-2" name="username" value="<?php echo $_SESSION['username_warung'] ?>">
                    </div>
                    <div class="mb-2.5">
                        <label class="form-label small text-muted mb-1">Password Saat Ini</label>
                        <input type="password" class="form-control py-2" name="passwordLama" required>
                    </div>
                    <div class="mb-2.5">
                        <label class="form-label small text-muted mb-1">Password Baru</label>
                        <input type="password" class="form-control py-2" name="passwordBaru" required>
                    </div>
                    <div class="mb-3.5">
                        <label class="form-label small text-muted mb-1">Konfirmasi Password</label>
                        <input type="password" class="form-control py-2" name="repasswordBaru" required>
                    </div>
                    <button type="submit" class="btn w-100 py-2 rounded-2 small fw-medium text-white" name="ubah_password_validate" value="1234" style="font-size: 0.85rem; background-color: var(--primary-emerald);">Perbarui Data</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ubah Profile -->
<div class="modal fade" id="UbahProfile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border rounded-3 shadow-sm bg-white">
            <div class="modal-header border-0 pt-3.5 px-3.5 pb-0">
                <h6 class="fw-bold m-0" style="color: var(--primary-emerald);">Perbarui Data Akun</h6>
                <button type="button" class="btn-close small" style="font-size: 0.75rem;" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3.5">
                <form class="needs-validation" novalidate action="proses/proses_ubah_profile.php" method="POST">
                    <div class="mb-2.5">
                        <label class="form-label small text-muted mb-1">Username Utama</label>
                        <input disabled type="email" class="form-control bg-light border-0 py-2" name="username" value="<?php echo $_SESSION['username_warung'] ?>">
                    </div>
                    <div class="mb-2.5">
                        <label class="form-label small text-muted mb-1">Nama Lengkap</label>
                        <input type="text" class="form-control py-2" name="nama" required value="<?php echo $records['nama'] ?>">
                    </div>
                    <div class="mb-2.5">
                        <label class="form-label small text-muted mb-1">Nomor Kontak</label>
                        <input type="number" class="form-control py-2" name="nohp" required value="<?php echo $records['nohp'] ?>">
                    </div>
                    <div class="mb-3.5">
                        <label class="form-label small text-muted mb-1">Alamat Operasional</label>
                        <textarea class="form-control py-2" style="height: 80px" name="alamat" required><?php echo $records['alamat'] ?></textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-3 py-1.5 rounded-2 small text-muted" style="font-size: 0.85rem;" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn px-3 py-1.5 rounded-2 small fw-medium text-white" style="font-size: 0.85rem; background-color: var(--primary-emerald);" name="ubah_profile_validate" value="1234">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>