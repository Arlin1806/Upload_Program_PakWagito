<?php
 if($_REQUEST["nama"] || $_REQUEST["age"])
 {
 echo "Selamat datang". $_REQUEST['nama']. "<br>";
 echo "Anda". $_REQUEST['usia']. "Tahun.";
 exit();
 }
?>