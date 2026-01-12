<?php
session_start();
include("connect.php");
   $username = (isset($_POST['username'])) ? htmlentities($_POST["username"]) :"";
   $password = (isset($_POST['password'])) ? md5(htmlentities($_POST["password"])):"";
   if(!empty($_POST['submit_validate'])){ 
    $query = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$username' && password = '$password'");
    $hasil = mysqli_fetch_array($query);
    if($hasil){
        $_SESSION['username_ramen1'] = $username;
        header('location:../index.php?x=home');
    } else{ ?>
<script>
    alert("Login Gagal! Silahkan Cek Kembali Username dan Password Anda.");
    window.location.href = "../login";
</script>
    <?php
    }
}
?>

         