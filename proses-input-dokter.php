<?php

$id_dokter      = $_POST['id_dokter'];
$nama_dokter    = $_POST['nama_dokter'];
$spesialis      = $_POST['spesialis'];
$no_hp          = $_POST['no_hp'];
$jadwal_praktik = $_POST['jadwal_praktik']; 

include "koneksi.php";


$simpan=$koneksi->query("insert into dokter (id_dokter, nama_dokter, spesialis, no_hp, jadwal_praktik)
                           VALUES ('$id_dokter', '$nama_dokter', '$spesialis', '$no_hp', '$jadwal_praktik')");

if ($simpan==true) {
    header("location:admin.php?pesan=inputberhasil");
} else {
    echo "Error";
}
?>