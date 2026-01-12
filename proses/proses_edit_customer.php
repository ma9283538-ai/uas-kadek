<?php
session_start();
include "connect.php";

$id_customer = $_POST['id_customer'];
$nama_customer = mysqli_real_escape_string($conn, $_POST['nama_customer']);
$no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
$poin_loyalitas = $_POST['poin_loyalitas'];

$query = "UPDATE tb_customer SET nama_customer='$nama_customer', no_telepon='$no_telepon', email='$email', 
          alamat='$alamat', poin_loyalitas=$poin_loyalitas WHERE id_customer=$id_customer";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('✓ Pelanggan berhasil diperbarui!'); window.location.href = '../index.php?x=customer_management';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
