<?php include "navbar.php"; ?>

<div class="container">
		<div class="row">
			<div class="col-md-8">
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> Hubungi Kami</h2>
				<?php 

					if(@$_GET['pesan']=="inputBerhasil"){

					?>
									<div class="alert alert-success">
									Terima kasih, pesan anda sudah terkirim!
									</div>
					<?php

					}

					?>
					<form action="proses-komentar.php" method="post">
						<table class="table table-hover">
							<tr>
								<td>Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
								</td>
							</tr>
							<tr>
								<td>Alamat Email
								<input type="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
								</td>
							</tr>
							<tr>
								<td>Pesan
								<textarea name="pesan" class="form-control input-md" required> </textarea>
								</td>
							</tr>
							<tr>
								<td>
								<input type="submit" value="Kirim" class="btn btn-lg btn-info"> <input type="reset" value="Batal" class="btn btn-lg btn-warning">
								</td>
							</tr>
						</table>
					</form>
				</div>
      </div>

<div class="container">
          
         <h1>Kontak Kami</h1>
           <p><b>Whatsapp</b></p>
             <p>+6281235467813(Chat only)<br>
             (Biasanya membalas dalam 1 jam, Jam operasional pukul 08.00-17.00 setiap senin-sabtu)</p>

           <h3>Email</h3>
             <p>medika449@gmail.com</p>

            <h3>Telepon</h3>
            <p>082160365113</p>
       </div>

       <footer>
			<div class="container-fluid" style="background-color: white; margin-top: 4%; margin-bottom: 2%">
				<div class="row">
					<div class="col-md-12">
						<center>
							<p>
								Copyright ©2025 Klinik Medika Sejahtera. All rights reserved. Powered & Designed by Reza Amanda
							</p>
						</center>
					</div>
				</div>
			</div>
		</footer>