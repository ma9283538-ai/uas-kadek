<?php
session_start();
include "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_menu = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    
    // Handle file upload
    $gambar = '';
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
    
    // Insert ke database
    $query = mysqli_query($conn, "INSERT INTO tb_menu (nama_menu, id_kategori, harga, stok, gambar, catatan) 
                                  VALUES ('$nama_menu', '$id_kategori', '$harga', '$stok', '$gambar', '$catatan')");
    
    if ($query) {
        $_SESSION['success'] = "Menu berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan menu: " . mysqli_error($conn);
    }
    
    header('location:../index.php?x=menu');
}
?>
