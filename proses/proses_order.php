<?php
session_start();
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_menu = mysqli_real_escape_string($conn, $_POST['id_menu']);
    $jumlah = intval($_POST['jumlah']);
    $catatan_order = mysqli_real_escape_string($conn, $_POST['catatan_order']);
    $username = $_SESSION['username_ramen1'] ?? 'customer';
    
    // Ambil data menu
    $query_menu = mysqli_query($conn, "SELECT * FROM tb_menu WHERE id_menu = '$id_menu'");
    $menu = mysqli_fetch_array($query_menu);
    
    if (!$menu) {
        $_SESSION['error'] = "Menu tidak ditemukan!";
        header('location:../index.php?x=menu_customer');
        exit;
    }
    
    // Validasi stok
    if ($menu['stok'] < $jumlah) {
        $_SESSION['error'] = "Stok tidak mencukupi! Stok tersedia: " . $menu['stok'] . " pcs";
        header('location:../index.php?x=menu_customer');
        exit;
    }
    
    // Hitung subtotal
    $subtotal = $menu['harga'] * $jumlah;
    
    // Cek apakah ada order pending dari user ini
    $query_pending = mysqli_query($conn, "SELECT * FROM tb_order WHERE id_user = '$username' AND status_order = 'pending' LIMIT 1");
    $pending_order = mysqli_fetch_array($query_pending);
    
    if ($pending_order) {
        // Pesanan sudah ada, update total harga
        $id_order = $pending_order['id_order'];
        $new_total = $pending_order['total_harga'] + $subtotal;
        
        $update_order = "UPDATE tb_order SET total_harga = $new_total WHERE id_order = $id_order";
        mysqli_query($conn, $update_order);
    } else {
        // Buat pesanan baru
        $insert_order = "INSERT INTO tb_order (id_user, total_harga, metode_pembayaran) 
                         VALUES ('$username', $subtotal, 'pending')";
        
        if (!mysqli_query($conn, $insert_order)) {
            $_SESSION['error'] = "Gagal membuat pesanan: " . mysqli_error($conn);
            header('location:../index.php?x=menu_customer');
            exit;
        }
        
        $id_order = mysqli_insert_id($conn);
    }
    
    // Tambah item ke order detail
    $insert_detail = "INSERT INTO tb_order_detail (id_order, id_menu, jumlah, harga_satuan, subtotal) 
                      VALUES ($id_order, $id_menu, $jumlah, " . $menu['harga'] . ", $subtotal)";
    
    if (mysqli_query($conn, $insert_detail)) {
        // Update stok menu (kurangi)
        $new_stok = $menu['stok'] - $jumlah;
        $update_stok = "UPDATE tb_menu SET stok = $new_stok WHERE id_menu = $id_menu";
        mysqli_query($conn, $update_stok);
        
        $_SESSION['success'] = "✓ Menu berhasil ditambahkan ke pesanan! Total pesanan: Rp " . number_format($pending_order['total_harga'] + $subtotal, 0, ',', '.');
    } else {
        $_SESSION['error'] = "Gagal menambahkan item: " . mysqli_error($conn);
    }
    
    header('location:../index.php?x=order');
    exit;
}
?>
