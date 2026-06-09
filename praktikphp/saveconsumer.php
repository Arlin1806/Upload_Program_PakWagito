<?php
include 'connect.php';
		$sql="INSERT INTO consumer VALUES(
			'',
			'".$_POST['name']."',
			'".$_POST['address']."',
			'".$_POST['phone']."'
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