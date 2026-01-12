<?php
session_start();
include "connect.php";

$nama_promo = mysqli_real_escape_string($conn, $_POST['nama_promo']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$tipe_promo = $_POST['tipe_promo'];
$nilai_diskon = $_POST['nilai_diskon'];
$tanggal_mulai = $_POST['tanggal_mulai'];
$tanggal_selesai = $_POST['tanggal_selesai'];

$query = "INSERT INTO tb_promo (nama_promo, deskripsi, tipe_promo, nilai_diskon, tanggal_mulai, tanggal_selesai) 
          VALUES ('$nama_promo', '$deskripsi', '$tipe_promo', $nilai_diskon, '$tanggal_mulai', '$tanggal_selesai')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('✓ Promo berhasil dibuat!'); window.location.href = '../index.php?x=promo_management';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
