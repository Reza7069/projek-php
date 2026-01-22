<?php include "navbar.php";  ?>
<div style="
    background-color: #f1f1f1;  
">
<title>Pendaftaran Pasien - Klinik Medika Sejahtera</title>
<h2 style="text-align:center;">Form Pendaftaran Pasien</h2>

<form id="formDaftar" style="max-width:500px; margin:auto;">

    <label>Nama Lengkap</label><br>
    <input type="text" id="nama" required style="width:100%; padding:8px;"><br><br>

    <label>NIK</label><br>
    <input type="text" id="nik" required style="width:100%; padding:8px;"><br><br>

    <label>Tanggal Lahir</label><br>
    <input type="date" id="tanggal_lahir" required style="width:100%; padding:8px;"><br><br>

    <label>Nomor HP</label><br>
    <input type="text" id="hp" required style="width:100%; padding:8px;"><br><br>

    <label>Alamat</label><br>
    <textarea id="alamat" required style="width:100%; padding:8px;"></textarea><br><br>

     <?php include "koneksi.php"; ?>

     <label>Pilih Dokter</label><br>
     <select id="dokter" required style="width:100%; padding:8px;">
     <option value="">-- Pilih Dokter --</option>

     <?php
      $query = mysqli_query($koneksi, "SELECT nama_dokter, spesialis FROM dokter");
      while ($d = mysqli_fetch_array($query)) {
        echo "<option value='".$d['nama_dokter']." - ".$d['spesialis']."'>
              ".$d['nama_dokter']." - ".$d['spesialis']."
              </option>";
        }
       ?>
      </select><br><br>



    <label>Pilih Jadwal</label><br>
    <select id="jadwal" required style="width:100%; padding:8px;">
        <option value="">-- Pilih Jadwal --</option>
        <option>Senin - 08.00-21.00</option>
        <option>Selasa - 08.00-21.00</option>
        <option>Rabu - 08.00-21.00</option>
        <option>Kamis - 08.00-21.00</option>
        <option>Jumat - 08.00-20.00</option>
        <option>Sabtu - 08.00-20.00</option>
    </select><br><br>

    <button type="button" onclick="kirimWa()" style="width:100%; padding:10px; background:blue; color:white; border:none;">
        Daftar via WhatsApp
    </button>

</form>

<script>
function kirimWa() {
    let nama = document.getElementById("nama").value;
    let nik = document.getElementById("nik").value;
    let tgl = document.getElementById("tanggal_lahir").value;
    let hp = document.getElementById("hp").value;
    let alamat = document.getElementById("alamat").value;
    let dokter = document.getElementById("dokter").value;
    let jadwal = document.getElementById("jadwal").value;

    if (nama === "" || nik === "" || tgl === "" || hp === "" || alamat === "" || dokter === "" || jadwal === "") {
        alert("Harap lengkapi semua formulir.");
        return;
    }

    let nomorKlinik = "6282177147473"; 

    let pesan =
        "Pendaftaran Pasien Klinik Medika Sejahtera:%0A%0A" +
        "Nama: " + nama + "%0A" +
        "NIK: " + nik + "%0A" +
        "Tanggal Lahir: " + tgl + "%0A" +
        "Nomor HP: " + hp + "%0A" +
        "Alamat: " + alamat + "%0A" +
        "Dokter: " + dokter + "%0A" +
        "Jadwal: " + jadwal + "%0A%0A" +
        "Mohon diproses. Terima kasih.";

    let url = "https://wa.me/" + nomorKlinik + "?text=" + pesan;

    window.open(url, "_blank");
}
</script>

</div>


