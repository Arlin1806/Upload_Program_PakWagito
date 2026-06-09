<?php
 if($_REQUEST["nama"] || $_REQUEST["age"])
 {
 echo "Selamat datang". $_REQUEST['nama']. "<br>";
 echo "Anda". $_REQUEST['usia']. "Tahun.";
 exit();
 }
?>
<html>
<body>
 <form action = "proses_request.php" method = "POST">
 Nama: <input type = "text" name = "nama" >
 Umur: <input type = "text" name = "usia" >
 <input type = "submit" >
 </form>
</body>
</html>