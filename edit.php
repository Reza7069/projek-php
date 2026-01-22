<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "SELECT * FROM dokter WHERE id_dokter='$id'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Dokter</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/styles.css" rel="stylesheet">


    
</head>
<body>

<div class="container">
    <h3>Edit Data Dokter</h3>

    <form method="POST" action="update.php">
        <input type="hidden" name="id_dokter" value="<?php echo $data['id_dokter']; ?>">

        <div class="mb-3">
            <label>Nama Dokter</label>
            <input type="text" name="nama_dokter" class="form-control"
                   value="<?php echo $data['nama_dokter']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Spesialis</label>
            <input type="text" name="spesialis" class="form-control"
                   value="<?php echo $data['spesialis']; ?>" required>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control"
                   value="<?php echo $data['no_hp']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Jadwal Praktik</label>
            <input type="text" name="jadwal_praktik" class="form-control"
                   value="<?php echo $data['jadwal_praktik']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="admin.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="bootstrap/js/scripts.js"></script>


</body>
</html>