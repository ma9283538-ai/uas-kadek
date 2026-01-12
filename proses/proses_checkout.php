<?php
session_start();
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_order = intval($_POST['id_order']);
    $metode_pembayaran = mysqli_real_escape_string($conn, $_POST['metode_pembayaran']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Update order status to processing
    $query = "UPDATE tb_order SET status_order = 'processing', metode_pembayaran = '$metode_pembayaran', catatan = '$catatan' WHERE id_order = $id_order";
    
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "✓ Pesanan berhasil dikonfirmasi! Pesanan sedang diproses.";
    } else {
        $_SESSION['error'] = "❌ Gagal mengkonfirmasi pesanan: " . mysqli_error($conn);
    }
    
    header('location:../index.php?x=order');
    exit;
}

header('location:../index.php?x=order');
?>
