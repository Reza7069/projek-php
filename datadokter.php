<?php include "navbar.php"; ?>

<!DOCTYPE HTML>
<html>
<head>
    <title>Data Dokter</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">


    <h1>Data Dokter</h1>
   
   


    <table id="datatables" class="table table-bordered">
        <thead>
        <tr>
            <th style="text-align:left; direction: rtl">Id Dokter</th>
            <th>Nama Dokter</th>
            <th>Spesialis</th> 
            <th style="text-align:left; direction: rtl">No Hp</th>
            <th>Jadwal Praktik</th>


           
        </tr>
        </thead>
        <tbody>

        <?php
        include "koneksi.php";    

        $sql = $koneksi->query("SELECT * FROM dokter");

        while ($data = $sql->fetch_assoc()) {
        ?>
            <tr>
                <td style="text-align:left;"><?php echo $data['id_dokter']; ?></td>
                <td><?php echo $data['nama_dokter']; ?></td>
                <td><?php echo $data['spesialis']; ?></td>
                <td style="text-align:left;"><?php echo $data['no_hp']; ?></td>
                 <td><?php echo $data['jadwal_praktik']; ?></td>

                

            </tr>
        <?php 
        }

     ?>
     </tbody>
    </table>
    </div>
    </div>
    </div>

    <script src="bootstrap/js/jQuery.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="DataTables/datatables.min.js"></script>

     <script type="text/javascript">
     $(document).ready(function(){
        $('#datatables').DataTable();
     });
    </script>

</body>
</html>