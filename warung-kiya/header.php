<?php 
include "proses/koneksi.php";
$query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username='$_SESSION[username_warung]'");
$records = mysqli_fetch_array($query);
?>
<nav class="navbar navbar-expand navbar-dark bg-success sticky-top" style="box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
    <link rel="stylesheet" href="assets/css/style.css">
    <div class="container-lg">
        <a class="navbar-brand" href="." style=" font-family: 'Playfair Display', italic;"> WarungKiya</a>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <?php
                        echo $hasil['username'];
                        ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-2">
                        <!-- ini hover -->
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#UbahProfile"><i class="bi bi-person-circle"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#ModalUbahPassword"><i class="bi bi-key"></i> Ubah Password</a></li>
                        <li><a class="dropdown-item" href="logout"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Modal ubah pw -->
<div class="modal fade" id="ModalUbahPassword" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Ubah Password</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body mb-3">
                <form class="needs-validation" novalidate action="proses/proses_ubah_password.php" method="POST">
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input disabled type="email" class="form-control" id="floatingInput" placeholder="name@example.com" name="username" required value="<?php echo $_SESSION['username_warung'] ?>">
                            <label for="floatingInput">Masukkan Username/Email Anda</label>
                            <div class="invalid-feedback text-start">
                                Tolong Masukkan Username/Email Anda
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="floatingPassword" name="passwordLama" required>
                            <label for="floatingInput">Masukkan Password Lama Anda</label>
                            <div class="invalid-feedback text-start">
                                Tolong Masukkan Password lama
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="floatingInput" name="passwordBaru" required>
                            <label for="floatingInput">Masukkan Password Baru Anda</label>
                            <div class="invalid-feedback text-start">
                                Tolong Masukkan Password Baru
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="floatingPassword" name="repasswordBaru" required>
                            <label for="floatingInput">Masukkan Ulang Password Baru Anda</label>
                            <div class="invalid-feedback text-start">
                                Tolong Masukkan Ulang Password baru
                            </div>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" name="ubah_password_validate" value="1234">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal end ubah pw-->

<!-- Modal ubah profile -->
<div class="modal fade" id="UbahProfile" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Ubah Password</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body mb-3">
                <form class="needs-validation" novalidate action="proses/proses_ubah_profile.php" method="POST">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-floating mb-3">
                                <input disabled type="email" class="form-control" id="floatingInput" placeholder="name@example.com" name="username" required value="<?php echo $_SESSION['username_warung'] ?>">
                                <label for="floatingInput">Masukkan Username/Email Anda</label>
                                <div class="invalid-feedback text-start">
                                    Tolong Masukkan Username/Email Anda
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="floatingNama" name="nama" required value="<?php echo $records['nama'] ?>">
                                <label for="floatingInput">Masukkan Nama</label>
                                <div class="invalid-feedback text-start">
                                    Tolong Masukkan Nama Anda
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-floating mb-3">
                                <input type="number" class="form-control" id="floatingInput" name="nohp" required value="<?php echo $records['nohp'] ?>">
                                <label for="floatingInput">Masukkan Nomor HP</label>
                                <div class="invalid-feedback text-start">
                                    Tolong Masukkan Nomor HP
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="" style="height: 100px" name="alamat"><?php echo $records['alamat'] ?></textarea>
                                <label for="floatingInput">Masukkan Alamat</label>
                                <div class="invalid-feedback text-start">
                                    Tolong Masukkan Alamat
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-tertiary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success" name="ubah_profile_validate" value="1234">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal end ubah profile-->