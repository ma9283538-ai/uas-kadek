<?php
session_start();
include "connect.php";

$kategori_expense = $_POST['kategori_expense'];
$deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
$jumlah_expense = $_POST['jumlah_expense'];
$tanggal_expense = $_POST['tanggal_expense'];
$id_user = $_SESSION['username_ramen1'] ?? 'system';

$query = "INSERT INTO tb_expense (kategori_expense, deskripsi, jumlah_expense, tanggal_expense, id_user) 
          VALUES ('$kategori_expense', '$deskripsi', $jumlah_expense, '$tanggal_expense', '$id_user')";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('✓ Pengeluaran berhasil dicatat!'); window.location.href = '../index.php?x=financial';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
