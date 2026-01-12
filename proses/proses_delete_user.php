<?php
include "connect.php";

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "DELETE FROM tb_user WHERE id='$id'";
    
    if(mysqli_query($conn, $query)) {
        header('Location: ../main.php?x=user&status=delete_success');
    } else {
        header('Location: ../main.php?x=user&status=delete_error');
    }
}
?>
