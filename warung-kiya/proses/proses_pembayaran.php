<?php
session_start();
include "koneksi.php";
$kode_order = (isset($_POST['kode_order'])) ? htmlentities($_POST['kode_order']) : "";
$pesanan = (isset($_POST['pesanan'])) ? htmlentities($_POST['pesanan']) : "";
$pelanggan = (isset($_POST['pelanggan'])) ? htmlentities($_POST['pelanggan']) : "";
$total = (isset($_POST['total'])) ? htmlentities($_POST['total']) : "";
$uang = (isset($_POST['uang'])) ? htmlentities($_POST['uang']) : "";
$ppn = $total * 0.12;
$total_bayar = $total + $ppn;
$kembalian = $uang - $total_bayar;


if (!empty($_POST['pembayaran_validate'])) {
    $select = mysqli_query($conn, "SELECT * FROM tb_pembayaran WHERE id_pembayaran = '$kode_order'");
    if (mysqli_num_rows($select) > 0) {
        $message = '<script>alert("Pembayaran sudah dibayar")
                        window.location="../?x=orderitem&order=' . $kode_order . '&pesanan=' . $pesanan . '&pelanggan=' . $pelanggan . '"</script>';
    } else {
        if ($kembalian < 0) {
            $message = '<script>alert("Maaf, Nominal uang tidak mencukupi")
                            window.location="../?x=orderitem&order=' . $kode_order . '&pesanan=' . $pesanan . '&pelanggan=' . $pelanggan . '"</script>';
        } else {
            $query = mysqli_query($conn, "INSERT INTO tb_pembayaran (id_pembayaran,nominal_uang,total_bayar) values ('$kode_order','$uang','$total')");
            if ($query) {
                echo '<script>
    alert("Pembayaran Berhasil\nUANG KEMBALIAN: IDR ' . number_format($kembalian, 0, ',', '.') . '");
    window.location.href = "../?x=orderitem&order=' . $kode_order . '&pesanan=' . $pesanan . '&pelanggan=' . $pelanggan . '";
</script>';
            } else {
                $message = '<script>alert("Pembayaran Gagal")
                                        window.location="../?x=orderitem&order=' . $kode_order . '&pesanan=' . $pesanan . '&pelanggan=' . $pelanggan . '"</script>';
            }
        }
    }
}
echo $message;



// alert("Pembayaran Berhasil \nUANG KEBALIAN IDR ' .$kembalian.'")
//                                 window.location="../?x=orderitem&order=' . $kode_order . '&pesanan=' . $pesanan . '&pelanggan=' . $pelanggan . '"
