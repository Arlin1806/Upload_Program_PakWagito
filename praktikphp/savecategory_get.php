<?php

include 'connect.php';

$StrSQL="insert into category values ('','" . $_GET['category'] . "')";

echo $StrSQL . "<br>";

$result=mysqli_query($id,$StrSQL);

if($result)
    echo "Data berhasil disimpan";
else
    echo "Error";

mysqli_close($id);

?>