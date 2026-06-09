<?php
 if($_POST["nama"] || $_POST["usia"])
 {
 echo "Selamat datang ". $_POST['nama']. "<br>";
 echo "Anda ". $_POST['usia']. " Tahun.";
 exit();
 }
?>