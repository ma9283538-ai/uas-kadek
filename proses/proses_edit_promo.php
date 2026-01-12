<?php
session_start();
include "connect.php";

$id_promo = $_POST['id_promo'];
$nama_promo = mysqli_real_escape_string($conn, $_POST['nama_promo']);
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$tipe_promo = $_POST['tipe_promo'];
$nilai_diskon = $_POST['nilai_diskon'];
$tanggal_mulai = $_POST['tanggal_mulai'];
$tanggal_selesai = $_POST['tanggal_selesai'];

$query = "UPDATE tb_promo SET nama_promo='$nama_promo', deskripsi='$deskripsi', tipe_promo='$tipe_promo', 
          nilai_diskon=$nilai_diskon, tanggal_mulai='$tanggal_mulai', tanggal_selesai='$tanggal_selesai' 
          WHERE id_promo=$id_promo";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('✓ Promo berhasil diperbarui!'); window.location.href = '../index.php?x=promo_management';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
