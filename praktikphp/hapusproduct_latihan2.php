<?php
include 'connect.php';

$sql="delete from product where code=".$_POST['code'];

if(mysqli_query($id,$sql))
    echo "Data berhasil dihapus";
else
    echo "Gagal";

mysqli_close($id);
?>