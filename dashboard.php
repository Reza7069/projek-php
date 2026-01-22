<?php
session_start();

// Cek login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin </title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="bootstrap/css/styles.css" rel="stylesheet">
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
          <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
            <span class="sr-only">Toggle Navigation</span>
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
    <center>
    <h2>Selamat Datang,Reza </h2>
    <p>Ini adalah halaman dashboard admin.</p>

    <a href="admin.php" class="btn btn-info">Data Dokter</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
    </center>
</div>
<script src="bootstrap/js/jquery.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="bootstrap/js/scripts.js"></script>

</body>
</html>