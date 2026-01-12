<?php
session_start();
include "connect.php";

$id_promo = $_GET['id'] ?? 0;

// Delete promo
$query = "DELETE FROM tb_promo WHERE id_promo = $id_promo";
mysqli_query($conn, $query);

echo "<script>alert('✓ Promo berhasil dihapus!'); window.location.href = '../index.php?x=promo_management';</script>";
?>
