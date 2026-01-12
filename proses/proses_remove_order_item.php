<?php
session_start();
include "connect.php";

$id_order = $_GET['id'] ?? 0;
$id_detail = $_GET['id'] ?? 0;

if ($id_detail > 0) {
    // Get order detail info
    $q = mysqli_query($conn, "
        SELECT od.*, m.id_menu, m.stok 
        FROM tb_order_detail od
        JOIN tb_menu m ON od.id_menu = m.id_menu
        WHERE od.id_detail = $id_detail
    ");
    
    $detail = mysqli_fetch_array($q);
    
    if ($detail) {
        $id_order = $detail['id_order'];
        
        // Return stok back to menu
        $new_stok = $detail['stok'] + $detail['jumlah'];
        mysqli_query($conn, "UPDATE tb_menu SET stok = $new_stok WHERE id_menu = " . $detail['id_menu']);
        
        // Reduce order total
        $q_order = mysqli_query($conn, "SELECT total_harga FROM tb_order WHERE id_order = $id_order");
        $order = mysqli_fetch_array($q_order);
        
        $new_total = $order['total_harga'] - $detail['subtotal'];
        
        if ($new_total <= 0) {
            // Delete order jika tidak ada item lagi
            mysqli_query($conn, "DELETE FROM tb_order WHERE id_order = $id_order");
        } else {
            // Update order total
            mysqli_query($conn, "UPDATE tb_order SET total_harga = $new_total WHERE id_order = $id_order");
        }
        
        // Delete item
        mysqli_query($conn, "DELETE FROM tb_order_detail WHERE id_detail = $id_detail");
        
        $_SESSION['success'] = "✓ Item berhasil dihapus dari pesanan!";
    }
}

header('location:../index.php?x=order');
?>
