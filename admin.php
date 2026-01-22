<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Input Data Dokter</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="DataTables/datatables.min.css" rel="stylesheet">

    <style>
        body{
            padding-top: 70px;
        }
        </style>
</head>
<body>
    <nav class="navbar navbar-default navbar-fixed-top" id="scrollspy">
      <div class="container">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
            <span class="sr-only">Toggle Nav</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <a class="navbar-brand"  ><img src="image/logo.jpeg" alt="logo" style="height:30px; margin-top:-5px; display:inline;">Klinik Medika Sejahtera</a>
        </div>
        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
          <ul class="nav navbar-nav navbar-right">
            <li class="active">
			<a href="dashboard.php"><span class="glyphicon glyphicon-home"></span> Dashboard </a>
			</li>
            <li>
				<a href="admin.php"><span class="glyphicon glyphicon-user"></span> Data Dokter</a>
			</li>
			
			<li>
				<a href="logout.php"><span class="glyphicon glyphicon-log-out"></span> Logout</a>
			</li>
          </ul>
        </div>
      </div>
    </nav>


    <div class="container">
        <div class="row">
            <div class="col-md-12">


    <h1>Input Data Dokter</h1>
    <?php
    if(@$_GET['pesan']=="inputBerhasil"){  
    ?>

    <div class="alert alert-success">
        Penyimpanan Berhasil
    </div>

    <?php

    }
    ?>

    <table id="datatables" class="table table-bordered">
        <thead>
        <tr>
            <th style="text-align:left; direction: rtl">Id Dokter</th>
            <th>Nama Dokter</th>
            <th>Spesialis</th> 
            <th>No Hp</th>
            <th>Jadwal Praktik</th>


            <th>
                <a href="input-dokter.php">
                    <button class="btn btn-info glyphicon glyphicon-plus"></button>
                </a>
           </th>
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
                <td><?php echo $data['no_hp']; ?></td>
                 <td><?php echo $data['jadwal_praktik']; ?></td>

                <td> 
                    <a href="edit.php?id=<?php echo $data['id_dokter'];?>">
                        <button class="btn btn-xs btn-danger glyphicon glyphicon-edit"></button>
                    </a>

                    <a href="hapus.php?id=<?php echo $data['id_dokter'];?>" onclick=" return confirm('anda yakin menghapus data?')">
                        <button class="btn btn-xs btn-warning glyphicon glyphicon-remove"></button>
                    </a>
                </td>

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