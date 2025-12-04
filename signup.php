<?php include 'header.php'; ?>
<html>
<!-- PANGGIL MENU -->
<div id="isi">
<head>
<h2 style="text-align:center">DAFTAR PENGGUNA BARU </h2>
</head>
<body>
<form method="POST" action="signup_simpan.php">
<p>NOM KP<br>
<input type="text" name="id" placeholder="Taipkan 12 Digit nombor KP" pattern="[0-9]{12}" 
oninvalid="this.setCustomValidity('Sistem hanya menerima 12 digit nombor KP. Sila taip semula.')"
oninput="this.setCustomValidity('')" size="30" required></p>
<p>PASSWORD<br>
<input type="text" name="password" placeholder="1 hingga
50 huruf" minLength='1' maxLength='50'
size="30" required></p>
<p>NAMA<br>
<input type="text" name="nama" placeholder="Nama Anda"
size="60" required></p>
<p>NOM HP<br>
<input type="text" name="nomhp"
placeholder="Tanpa Tanda -" maxLength='13'
size="30" onkeypress='return event.charCode >= 48 &&
event.charCode <= 57 && -' required></p>
<br>
<div>
<button name="hantar" type="submit">DAFTAR</button>
<button type="reset">RESET</button>
</div>
</form>
<p>
<form action="index.php">
<button type="submit">Kembali</button></form>
<p>
<font color='red'>*Pastikan maklumat anda betul sebelum
membuat pendaftaran.</font>
</body>
</div>
</html>