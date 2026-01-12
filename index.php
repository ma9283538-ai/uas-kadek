<?php
session_start();
include "proses/connect.php";
if (!empty($_SESSION['username_ramen1'])) {
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username ='" . $_SESSION['username_ramen1'] . "'");
    $hasil = mysqli_fetch_array($query);
    if (!$hasil) {
        // Jika user tidak ditemukan, logout
        header('location:logout');
        exit;
    }
    // Debug: echo "Hasil: " . print_r($hasil, true);
}

if (isset($_GET['x']) && $_GET['x'] == 'home') {
    $page = 'home.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'order') {
    $page = 'order.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'costumer') {
    $page = 'costumer.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'user') {
    if (isset($hasil['level']) && $hasil['level'] == 1) {
        $page = 'user.php';
        include 'main.php';
    } else {
        $page = 'home.php';
        include 'main.php';
    }
} elseif (isset($_GET['x']) && $_GET['x'] == 'report') {
    if(isset($hasil['level']) && $hasil['level'] == 1) {
        $page = 'report.php';
        include 'main.php';
    } else {
        $page = 'home.php';
        include 'main.php';
    }
} elseif (isset($_GET['x']) && $_GET['x'] == 'menu') {
    $page = 'menu.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'menu_customer') {
    $page = 'menu_customer.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'analytics') {
    $page = 'analytics.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'stock_management') {
    $page = 'stock_management.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'order_management') {
    $page = 'order_management.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'customer_management') {
    $page = 'customer_management.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'promo_management') {
    $page = 'promo_management.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'financial') {
    $page = 'financial.php';
    include 'main.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'login') {
    include 'login.php';
} elseif (isset($_GET['x']) && $_GET['x'] == 'logout') {
    include 'proses/proses_logout.php';
} else {
    $page = 'home.php';
    include 'main.php';
}
?>