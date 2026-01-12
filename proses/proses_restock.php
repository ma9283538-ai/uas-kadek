<?php
session_start();
include "connect.php";

$id_menu = $_POST['id_menu'];
$jumlah_restock = $_POST['jumlah_restock'];
$keterangan = $_POST['keterangan'];
$id_user = $_SESSION['username_ramen1'] ?? 'system';

// Get current stock
$query = mysqli_query($conn, "SELECT stok FROM tb_menu WHERE id_menu = $id_menu");
$row = mysqli_fetch_array($query);
$stok_sebelum = $row['stok'];
$stok_sesudah = $stok_sebelum + $jumlah_restock;

// Prevent negative stock
if ($stok_sesudah < 0) {
    echo "<script>alert('Stok tidak boleh negatif!'); window.history.back();</script>";
    exit;
}

// Update menu stock
$update_query = "UPDATE tb_menu SET stok = $stok_sesudah WHERE id_menu = $id_menu";
mysqli_query($conn, $update_query);

// Insert restock history
$insert_query = "INSERT INTO tb_restock (id_menu, id_user, jumlah_restock, stok_sebelum, stok_sesudah, keterangan) 
                 VALUES ($id_menu, '$id_user', $jumlah_restock, $stok_sebelum, $stok_sesudah, '$keterangan')";
mysqli_query($conn, $insert_query);

echo "<script>alert('✓ Stok berhasil diperbarui!'); window.location.href = '../index.php?x=stock_management';</script>";
?>
