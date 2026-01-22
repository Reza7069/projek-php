<?php
session_start();

include "koneksi.php";


$nama = $_POST['nama'];
$pasword = $_POST['pasword'];


$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE nama='$nama' AND pasword='$pasword'");
$cek = mysqli_num_rows($query);


if ($cek > 0) {
    $data = mysqli_fetch_assoc($query);
    $_SESSION['nama'] = $data['nama'];

    
    header("location:dashboard.php");
    exit;
} else {
    
    echo "<script>
            alert('Login gagal! Nama atau Pasword salah.');
            window.location='login.php';
         </script>";
}
?>