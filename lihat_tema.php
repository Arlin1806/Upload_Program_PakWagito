<?php
$nama=$_REQUEST["nama"];
$nilai=$_REQUEST["nilai"];
if($nilai >= 75)
echo $nama." Lulus";
else
echo $nama." Tidak Lulus";
?>