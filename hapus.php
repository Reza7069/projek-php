<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID dokter tidak ditemukan!");
}

$id_dokter = (int) $_GET['id']; 

$query = "DELETE FROM dokter WHERE id_dokter = $id_dokter";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Error query: " . mysqli_error($koneksi));
}

if (mysqli_affected_rows($koneksi) > 0) {
    echo "<script>
            alert('Data berhasil dihapus');
            window.location='admin.php';
          </script>";
} else {
    echo "<script>
            alert('Data gagal dihapus. Mungkin ada foreign key atau ID salah');
            window.location='admin.php';
          </script>";
}
?>