<?php
include 'connect.php';
$sql="INSERT INTO sale VALUES(
'',
'".$_POST['sale_date']."',
'".$_POST['consumer_code']."',
'".$_POST['product_code']."',
'".$_POST['qty']."'
)";
$result=mysqli_query($id,$sql);
if($result)
{
    echo "Data berhasil disimpan";
}
else
{
    echo "Error";
}
?>