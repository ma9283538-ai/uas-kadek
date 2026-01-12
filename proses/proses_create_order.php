<?php
session_start();
include "connect.php";

$id_customer = $_POST['id_customer'] ?? 0;
$id_user = $_SESSION['username_ramen1'] ?? 'system';
$total_harga = 0;

// Insert order
$query = "INSERT INTO tb_order (id_customer, id_user, metode_pembayaran) 
          VALUES ($id_customer, '$id_user', 'pending')";

if (mysqli_query($conn, $query)) {
    $id_order = mysqli_insert_id($conn);
    echo "<script>alert('✓ Pesanan berhasil dibuat!'); window.location.href = '../index.php?x=order_management';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
