<?php
include "connect.php";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $nohp = mysqli_real_escape_string($conn, $_POST['nohp']);

    $query = "INSERT INTO tb_user (nama, username, password, level, nohp) VALUES ('$nama', '$username', '$password', '$level', '$nohp')";
    
    if(mysqli_query($conn, $query)) {
        header('Location: ../main.php?x=user&status=success');
    } else {
        header('Location: ../main.php?x=user&status=error');
    }
}
?>
