<?php
session_start();
include "connect.php";

$id_order = $_GET['id'] ?? 0;
$status = $_GET['status'] ?? 'completed';

$query = "UPDATE tb_order SET status_order = '$status' WHERE id_order = $id_order";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('✓ Status pesanan berhasil diperbarui!'); window.location.href = '../index.php?x=order_management';</script>";
} else {
    echo "<script>alert('❌ Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
}
?>
