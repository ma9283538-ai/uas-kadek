<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "proses/connect.php";
if($conn){
    echo "Koneksi berhasil";
    $result = mysqli_query($conn, "SHOW DATABASES LIKE 'db_ramen1'");
    if(mysqli_num_rows($result) > 0){
        echo "<br>Database db_ramen1 ada";
    } else {
        echo "<br>Database db_ramen1 tidak ada";
    }
} else {
    echo "Koneksi gagal";
}
?>