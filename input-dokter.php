<!DOCTYPE html>
<html>
<head>
    <title>Input Data Dokter - Klinik Medika Sejahtera</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/styles.css" rel="stylesheet">
   
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Input Data Dokter <br> Klinik Medika Sejahtera</h2>

    <div class="card">
        <div class="card-body">
            <form action="proses-input-dokter.php" method="POST">

                <div class="form-group">
                    <label>ID Dokter</label>
                    <input type="text" name="id_dokter" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Nama Dokter</label>
                    <input type="text" name="nama_dokter" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Spesialis</label>
                    <input type="text" name="spesialis" class="form-control" required>
                </div>

                
                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" required>
                </div>

                
                <div class="form-group">
                    <label>Jadwal Praktik</label>
                    <textarea name="jadwal_praktik" class="form-control" required></textarea>
                </div>

                  <input type="submit" name="kirim" value="SIMPAN" class="btn btn-info">
                  <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">

                
            </form>
        </div>
    </div>
</div>
    <script src="bootstrap/js/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="bootstrap/js/scripts.js"></script>
</body>
</html>
