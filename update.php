<?php
include 'koneksi.php';

$id     = $_POST['id_dokter'];
$nama   = $_POST['nama_dokter'];
$spes   = $_POST['spesialis'];
$hp     = $_POST['no_hp'];
$jadwal = $_POST['jadwal_praktik'];

$update = mysqli_query($koneksi, "
    UPDATE dokter SET
    nama_dokter='$nama',
    spesialis='$spes',
    no_hp='$hp',
    jadwal_praktik='$jadwal'
    WHERE id_dokter='$id'
");

if ($update){
    header("location: admin.php");
    exit;
}else{
    echo "Data gagal diupdate";
}

?>


