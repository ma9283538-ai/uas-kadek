<?php
session_start();
include "connect.php";

if (isset($_GET['id'])) {
    $id_menu = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Ambil data menu untuk mendapatkan gambar lama
    $query_select = mysqli_query($conn, "SELECT gambar FROM tb_menu WHERE id_menu = '$id_menu'");
    $row = mysqli_fetch_array($query_select);
    
    if ($row) {
        // Hapus gambar lama jika ada
        if (!empty($row['gambar'])) {
            $path_file = "../assets/images/menu/" . $row['gambar'];
            if (file_exists($path_file)) {
                unlink($path_file);
            }
        }
        
        // Hapus data dari database
        $query = mysqli_query($conn, "DELETE FROM tb_menu WHERE id_menu = '$id_menu'");
        
        if ($query) {
            $_SESSION['success'] = "Menu berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus menu!";
        }
    }
}

header('location:../index.php?x=menu');
?>
