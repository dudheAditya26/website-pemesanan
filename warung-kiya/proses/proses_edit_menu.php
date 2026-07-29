<?php
include "koneksi.php";
$id = (isset($_POST['id_menu'])) ? htmlentities($_POST['id_menu']) : "";
$nama_menu = (isset($_POST['nama_menu'])) ? htmlentities($_POST['nama_menu']) : "";
$keterangan = (isset($_POST['keterangan'])) ? htmlentities($_POST['keterangan']) : "";
$kat_menu = (isset($_POST['kat_menu'])) ? htmlentities($_POST['kat_menu']) : "";
$harga = (isset($_POST['harga'])) ? htmlentities($_POST['harga']) : "";
$stok = (isset($_POST['stok'])) ? htmlentities($_POST['stok']) : "";

$kode_ran = rand(10000, 99999) . "-";
$targer_dir = "../assets/img/" . $kode_ran;
$targer_file = $targer_dir . basename($_FILES['foto']['name']);
$imageType = strtolower(pathinfo($targer_file, PATHINFO_EXTENSION));

if (!empty($_POST['input_menu_validate'])) {
    if ($_FILES['foto']['name'] != "") {
        //cek gambar atau bukan
        $cek = getimagesize($_FILES['foto']['tmp_name']);
        if ($cek === false) {
            $message = "ini bukan file gambar";
            $statusUpload = 0;
        } else {
            $statusUpload = 1;
            if (file_exists($targer_file)) {
                $message = "maaf file yang dimasukkan telah ada";
                $statusUpload = 0;
            } else {
                if ($_FILES['foto']['size'] > 5000000) { //5mb
                    $message = "file foto terlalu besar";
                    $statusUpload = 0;
                } else {
                    if ($imageType != "jpg" && $imageType != "png" && $imageType != "jpeg" && $imageType != "gif") {
                        $message = "maaf hanya diperbolehkan gambar yang memiliki format JPG, PNG, JPEG, dan, GIF";
                        $statusUpload = 0;
                    }
                }
            }
        }

        if ($statusUpload == 0) {
            $message = '<script>alert("' . $message . ', Gambar tidak dapat di upload");
                    window.location="../menu"</script>';
        } else {
            $select = mysqli_query($conn, "SELECT * FROM tb_menu WHERE id_menu = '$id_menu'");
            if (mysqli_num_rows($select) > 0) {
                $message = '<script>alert("nama menu yang diupload sudah ada");
        window.location="../menu"</script>';
            } else {
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $targer_file)) {
                    $query = mysqli_query($conn, "UPDATE tb_menu SET foto='" . $kode_ran . $_FILES['foto']['name'] . "', nama_menu='$nama_menu', keterangan='$keterangan', kategori='$kat_menu', harga='$harga', stok='$stok' WHERE id_menu='$id'");
                    if ($query) {
                        $message = '<script>alert("Data berhasil diupdate"); 
        window.location="../menu"</script>';
                    } else {
                        $message = '<script>alert("Data gagal diupdate");
        window.location="../menu"</script>';
                    }
                } else {
                    $message = '<script>alert("Maaf, terjadi kesalahan file tidak dapat diupload");
        window.location="../menu"</script>';
                }
            }
        }
    } else {
        // jika tidak upload gambar
        $query = mysqli_query($conn, "UPDATE tb_menu SET nama_menu='$nama_menu', keterangan='$keterangan', kategori='$kat_menu', harga='$harga', stok='$stok' WHERE id_menu='$id'");
        if ($query) {
            $message = '<script>alert("Data berhasil diupdate"); 
        window.location="../menu"</script>';
        } else {
            $message = '<script>alert("Data gagal diupdate");
        window.location="../menu"</script>';
        }
    }
}
echo $message;
