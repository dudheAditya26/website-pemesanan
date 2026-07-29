<?php
include "koneksi.php";
$id_menu = (isset($_POST['id_menu'])) ? htmlentities($_POST['id_menu']) : "";
$foto = (isset($_POST['foto'])) ? htmlentities($_POST['foto']) : "";


if (!empty($_POST['input_menu_validate'])) {
    $select = mysqli_query($conn, "SELECT id_menu FROM tb_menu WHERE id_menu = '$id_menu'");
    if (mysqli_num_rows(result: $select) > 0) {
        $message = '<script>alert("Data sudah pernah di pesan Jadi, data ini tidak bisa dihapus")
                    window.location="../menu"</script>';
    } else {
        $query = mysqli_query($conn, "DELETE FROM tb_menu WHERE id_menu='$id_menu'");
        if ($query) {
            unlink("../assets/img/$foto");
            $message = '<script>alert("Data berhasil didelete")
                    window.location="../menu"</script>';
        } else {
            $message = '<script>alert("Data gagal didelete")
                    window.location="../user"</script>';
        }
    }
}
echo $message;
