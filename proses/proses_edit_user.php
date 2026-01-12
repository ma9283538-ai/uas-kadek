<?php
include "connect.php";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $nohp = mysqli_real_escape_string($conn, $_POST['nohp']);

    $query = "UPDATE tb_user SET nama='$nama', username='$username', level='$level', nohp='$nohp' WHERE id='$id'";
    
    if(mysqli_query($conn, $query)) {
        header('Location: ../main.php?x=user&status=update_success');
    } else {
        header('Location: ../main.php?x=user&status=update_error');
    }
}
?>
