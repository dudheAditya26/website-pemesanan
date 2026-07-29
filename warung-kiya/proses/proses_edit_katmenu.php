<?php
include "koneksi.php";
$id = (isset($_POST['id_kat_menu'])) ? htmlentities($_POST['id_kat_menu']) : "";
$jenis_menu = (isset($_POST['jenis_menu'])) ? htmlentities($_POST['jenis_menu']) : "";
$katmenu = (isset($_POST['katmenu'])) ? htmlentities($_POST['katmenu']) : "";

if (!empty($_POST['input_katmenu_validate'])) {
    $select = mysqli_query($conn, "SELECT kategori_menu FROM tb_kategori_menu WHERE kategori_menu = '$katmenu'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("data sudah di pakai")
                    window.location="../katmenu"</script>';
    } else {
        $query = mysqli_query($conn, "UPDATE tb_kategori_menu SET jenis_menu='$jenis_menu', kategori_menu='$katmenu' WHERE id_kat_menu='$id'");
        if ($query) {
            $message = '<script>alert("Data berhasil diupdate")
                    window.location="../katmenu"</script>';
        } else {
            $message = '<script>alert("Data gagal diupdate")
                    window.location="../katmenu"</script>';
        }
    }
}
echo $message;
?>
