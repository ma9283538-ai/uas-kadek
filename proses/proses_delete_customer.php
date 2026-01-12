<?php
session_start();
include "connect.php";

$id_customer = $_GET['id'] ?? 0;

$query = "DELETE FROM tb_customer WHERE id_customer = $id_customer";
mysqli_query($conn, $query);

echo "<script>alert('✓ Pelanggan berhasil dihapus!'); window.location.href = '../index.php?x=customer_management';</script>";
?>
