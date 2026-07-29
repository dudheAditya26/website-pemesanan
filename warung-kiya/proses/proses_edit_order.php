<?php
session_start();
include "koneksi.php";
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : "";
$pesanan = (isset($_POST['pesanan'])) ? htmlentities($_POST['pesanan']) : "";
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : "";


if (!empty($_POST['edit_order_validate'])) {
        $query = mysqli_query($conn, "UPDATE tb_order SET pesanan='$pesanan',pelanggan='$pelanggan' WHERE id_order='$kode_order'");
        if ($query) {
            $message = '<script>alert("Data berhasil diedit")
                    window.location="../order"</script>';
        } else {
            $message = '<script>alert("Data gagal diedit")
                    window.location="../order"</script>';
        }
}
echo $message;
?>