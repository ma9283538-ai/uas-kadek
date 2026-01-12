<?php
session_start();
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_menu = mysqli_real_escape_string($conn, $_POST['id_menu']);
    $nama_menu = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Ambil gambar lama
    $query_select = mysqli_query($conn, "SELECT gambar FROM tb_menu WHERE id_menu = '$id_menu'");
    $row = mysqli_fetch_array($query_select);
    $gambar = $row['gambar'];
    
    // Handle file upload jika ada file baru
    if ($_FILES['gambar']['size'] > 0) {
        $nama_file = $_FILES['gambar']['name'];
        $ukuran_file = $_FILES['gambar']['size'];
        $tipe_file = $_FILES['gambar']['type'];
        $tmp_file = $_FILES['gambar']['tmp_name'];
        
        // Validasi tipe file
        $tipe_allowed = array('image/jpeg', 'image/jpg', 'image/png', 'image/gif');
        if (!in_array($tipe_file, $tipe_allowed)) {
            $_SESSION['error'] = "Tipe file gambar tidak didukung!";
            header('location:../index.php?x=menu');
            exit;
        }
        
        // Validasi ukuran file (max 2MB)
        if ($ukuran_file > 2097152) {
            $_SESSION['error'] = "Ukuran file terlalu besar! Maksimal 2MB";
            header('location:../index.php?x=menu');
            exit;
        }
        
        // Hapus gambar lama jika ada
        if (!empty($gambar)) {
            $path_file_lama = "../assets/images/menu/" . $gambar;
            if (file_exists($path_file_lama)) {
                unlink($path_file_lama);
            }
        }
        
        // Generate nama file unik
        $nama_file_baru = time() . '_' . basename($nama_file);
        $path_file = "../assets/images/menu/" . $nama_file_baru;
        
        // Buat folder jika belum ada
        if (!is_dir("../assets/images/menu")) {
            mkdir("../assets/images/menu", 0777, true);
        }
        
        // Upload file
        if (move_uploaded_file($tmp_file, $path_file)) {
            $gambar = $nama_file_baru;
        } else {
            $_SESSION['error'] = "Gagal upload gambar!";
            header('location:../index.php?x=menu');
            exit;
        }
    }
    
    // Update database
    $query = mysqli_query($conn, "UPDATE tb_menu SET 
                                  nama_menu = '$nama_menu',
                                  id_kategori = '$id_kategori',
                                  harga = '$harga',
                                  stok = '$stok',
                                  gambar = '$gambar',
                                  catatan = '$catatan'
                                  WHERE id_menu = '$id_menu'");
    
    if ($query) {
        $_SESSION['success'] = "Menu berhasil diupdate!";
    } else {
        $_SESSION['error'] = "Gagal mengupdate menu: " . mysqli_error($conn);
    }
    
    header('location:../index.php?x=menu');
}
?>
