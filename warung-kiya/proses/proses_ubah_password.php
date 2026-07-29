<?php
session_start();
include "koneksi.php";
$id = (isset($_POST['id_user'])) ? htmlentities($_POST['id_user']) : "";
$passwordlama = (isset($_POST['passwordLama'])) ? md5 (htmlentities($_POST['passwordLama'])) : "";
$passwordbaru = (isset($_POST['passwordBaru'])) ? md5 (htmlentities($_POST['passwordBaru'])): "";
$repasswordbaru = (isset($_POST['repasswordBaru'])) ? md5 (htmlentities($_POST['repasswordBaru'])) : "";

if (!empty($_POST['ubah_password_validate'])) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$_SESSION[username_warung]' && password = '$passwordlama'");
    $hasil = mysqli_fetch_array($query);
    // password 'password'
    if ($hasil) {
        if ($passwordbaru == $repasswordbaru){
        $query = mysqli_query($conn, "UPDATE tb_user SET password='$passwordbaru' WHERE username = '$_SESSION[username_warung]'");
        if ($query) {
                $message = '<script>alert("Password berhasil diubah")
                        window.history.back()</script>
                        </script>';
            } else {
                $message = '<script>alert("Password gagal diubah")
                window.history.back()</script>
                </script>';
            }
        }else{
            $message = '<script>alert("password baru tidak sama")
            window.history.back()</script>
            </script>';
        }
    } else { 
         $message = '<script>alert("password lama tidak sesuai")
                        window.history.back()</script>
                        </script>';
    }
}else{
    header('location:../home');
}
echo $message;
?>