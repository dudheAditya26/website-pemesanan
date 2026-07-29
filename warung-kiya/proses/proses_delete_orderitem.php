<?php
include "koneksi.php";
$id_list_order = (isset($_POST['id_list_order'])) ? htmlentities($_POST['id_list_order']) : "";
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : "";
$pesanan = (isset($_POST['pesanan'])) ? htmlentities($_POST['pesanan']) : "";
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : "";

if (!empty($_POST['delete_orderitem_validate'])) {
        $query = mysqli_query($conn, "DELETE FROM tb_list_order WHERE id_list_order='$id_list_order'");
        if ($query) {
            $message = '<script>alert("Data berhasil didelete")
                    window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
        } else {
            $message = '<script>alert("Data gagal didelete")
                    window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
        }
}
echo $message;
