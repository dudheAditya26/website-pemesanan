<?php
session_start();
include "koneksi.php";
$username = (isset($_POST['username'])) ? htmlentities($_POST['username']) : "";
$password = (isset($_POST['password'])) ? md5(htmlentities($_POST['password'])) : "";

if (!empty($_POST['submit_validate'])) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$username' && password = '$password'");
    $hasil = mysqli_fetch_array($query);
    // password 'password'
    if ($hasil) {
        $_SESSION['username_warung'] = $username;
        $_SESSION['level_warung'] = $hasil['level'];
        $_SESSION['id_warung'] = $hasil['id_user'];
        header('location:../home');
    } else { ?>
        <script>
            alert('Ada yang salah tolong coba kembali');
            window.location = '../login'
        </script>
<?php
    }
}
?>