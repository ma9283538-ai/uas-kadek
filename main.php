<?php
//session_start();
if(empty($_SESSION['username_ramen1'])){
    header('location:login');
}
include "proses/connect.php";

?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ramen1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/menu.css">
    <style>
        /* Ubah warna active dari biru ke merah */
        .nav-pills .nav-link.active,
        .nav-pills .show > .nav-link {
            background-color: #dc3545 !important;
        }
        
        .navbar-nav .nav-link.active {
            background-color: #dc3545 !important;
        }
    </style>
</head>

<body style="height: 3000px">
    <!-- header -->
    <?php include 'header.php'; ?>
    <!-- end header-->
    <div class="container-lg">
        <div class="row">
            <!--sidebar -->
            <?php include 'sidebar.php'; ?>
            <!-- end sidebar -->

            <!-- content -->
            <?php 
                include $page;  
            ?>
            <!-- end content -->
        </div>

        <div class="fixed-bottom text-center mb-2">
            by arsyad 2025
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>