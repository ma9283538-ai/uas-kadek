<?php
session_start();
include "connect.php";

$id_expense = $_GET['id'] ?? 0;

$query = "DELETE FROM tb_expense WHERE id_expense = $id_expense";
mysqli_query($conn, $query);

echo "<script>alert('✓ Pengeluaran berhasil dihapus!'); window.location.href = '../index.php?x=financial';</script>";
?>
