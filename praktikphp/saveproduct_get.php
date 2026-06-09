<?php
include 'connect.php';
if(isset($_GET['save_button']))
{
    $strSQL="INSERT INTO product VALUES (
            '',
            '".$_GET['name']."',
            '".$_GET['description']."',
            '".$_GET['price']."',
            '".$_GET['discount']."',
            '".$_GET['status_code']."',
            '".$_GET['category_code']."'
            )";
    echo $strSQL;
    $result=mysqli_query($id,$strSQL);
    if($result)
        printf("Data berhasil disimpan<br>");
    else
        printf("Error");
}
?>