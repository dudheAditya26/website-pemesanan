<?php
session_start();
include "koneksi.php";
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : "";
$pesanan = (isset($_POST['pesanan'])) ? htmlentities($_POST['pesanan']) : "";
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : "";


if (!empty($_POST['input_order_validate'])) {
    $select = mysqli_query($conn, "SELECT * FROM tb_order WHERE id_order = '$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("order yang dimasukkan sudah ada")
                    window.location="../order"</script>';
    } else {
        $query = mysqli_query($conn, "INSERT INTO tb_order (id_order,pesanan,pelanggan,pelayan) values ('$kode_order','$pesanan','$pelanggan','$_SESSION[id_warung]')");
        if ($query) {
            $message = '<script>alert("Data berhasil diinput")
                    window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
        } else {
            $message = '<script>alert("Data gagal diinput")
                    window.location="../order"</script>';
        }
    }
}
echo $message;
?>