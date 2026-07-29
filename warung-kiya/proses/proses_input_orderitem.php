<?php
session_start();
include "koneksi.php";
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : "";
$pesanan = (isset($_POST['pesanan'])) ? htmlentities($_POST['pesanan']) : "";
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : "";
$catatan = (isset($_POST['catatan'])) ? htmlentities($_POST['catatan']) : "";
$menu = (isset($_POST['menu'])) ? htmlentities($_POST['menu']) : "";
$jumlah = (isset($_POST['jumlah'])) ? htmlentities($_POST['jumlah']) : "";

if (!empty($_POST['input_orderitem_validate'])) {
    $select = mysqli_query($conn, "SELECT * FROM tb_list_order WHERE menu = '$menu' && kode_order = '$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("Item yang dimasukkan sudah ada")
                    window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
    } else {
        // Ambil stok dari menu
        $cekStok = mysqli_query($conn, "SELECT stok FROM tb_menu WHERE id_menu = '$menu'");
        $dataStok = mysqli_fetch_array($cekStok);

        if ($dataStok['stok'] <= 0) {
            $message = '<script>alert("Stok menu ini sudah habis. Maka Tidak bisa dipesan.")
                        window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
        } else if ($dataStok['stok'] < $jumlah) {
            $message = '<script>alert("Stok tidak mencukupi. Sisa stok: '.$dataStok['stok'].'")
                        window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
        } else {
            // Input ke list order
            $query = mysqli_query($conn, "INSERT INTO tb_list_order (menu, kode_order, jumlah, catatan) VALUES ('$menu', '$kode_order', '$jumlah', '$catatan')");
            if ($query) {
                // Kurangi stok di tb_menu
                $stokBaru = $dataStok['stok'] - $jumlah;
                mysqli_query($conn, "UPDATE tb_menu SET stok = '$stokBaru' WHERE id_menu = '$menu'");

                $message = '<script>alert("Data berhasil diinput")
                        window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
            } else {
                $message = '<script>alert("Data gagal diinput")
                        window.location="../?x=orderitem&order='.$kode_order.'&pesanan='.$pesanan.'&pelanggan='.$pelanggan.'"</script>';
            }
        }
    }
}
echo $message;
?>
