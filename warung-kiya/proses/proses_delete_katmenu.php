<?php
include "koneksi.php";
$id = (isset($_POST['id_kat_menu'])) ? htmlentities($_POST['id_kat_menu']) : "";


if (!empty($_POST['delete_kategori_validate'])) {
    $select = mysqli_query($conn, "SELECT kategori FROM tb_menu WHERE kategori = '$id'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("kategori sudah digunakan pada daftar menu maka tidak dapat dihapus")
                    window.location="../katmenu"</script>';
    } else {
        $query = mysqli_query($conn, "DELETE FROM tb_kategori_menu WHERE id_kat_menu='$id'");
        if ($query) {
            $message = '<script>alert("Data berhasil didelete")
                    window.location="../katmenu"</script>';
        } else {
            $message = '<script>alert("Data gagal didelete")
                    window.location="../katmenu"</script>';
        }
    }
}
echo $message;
