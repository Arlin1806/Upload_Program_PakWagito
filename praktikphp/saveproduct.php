<?php
include 'connect.php';
if(isset($_POST['save_button']))
{
    $strSQL="INSERT INTO product VALUES (
            '',
            '".$_POST['name']."',
            '".$_POST['description']."',
            '".$_POST['price']."',
            '".$_POST['discount']."',
            '".$_POST['status_code']."',
            '".$_POST['category_code']."'
            )";
    echo $strSQL;
    $result=mysqli_query($id,$strSQL);
    if($result)
        printf("Data berhasil disimpan<br>");
    else
        printf("Error");
}
?>