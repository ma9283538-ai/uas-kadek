<?php
session_start();
include "connect.php";

$nama_customer = mysqli_real_escape_string($conn, $_POST['nama_customer']);
$no_telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

$query = "INSERT INTO tb_customer (nama_customer, no_telepon, email, alamat) 
          VALUES ('$nama_customer', '$no_telepon', '$email', '$alamat')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('✓ Pelanggan berhasil ditambahkan!'); window.location.href = '../index.php?x=customer_management';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
