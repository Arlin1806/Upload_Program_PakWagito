<html>
<head>
<title>Input Product</title>
</head>
<body bgcolor="#FFFFFF">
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
<br>
<h1>INPUT PRODUCT</h1>
<form method="POST" name="forminputproduct">
<table border="0">
<tr>
    <td>Nama</td>
    <td>
        <input type="text" size="20" name="name">
    </td>
</tr>
<tr>
    <td>Description</td>
    <td>
        <input type="text" size="20" name="description">
    </td>
</tr>
<tr>
    <td>Price</td>
    <td>
        <input type="text" size="20" name="price">
    </td>
</tr>
<tr>
    <td>Discount</td>
    <td>
        <input type="text" size="20" name="discount">
    </td>
</tr>
<tr>
    <td>Status</td>
    <td>
        <select name="status_code">
            <option value="1">Ready</option>
            <option value="2">Order</option>
            <option value="3">Sold Out</option>
        </select>
    </td>
</tr>
<?php
$strSQL="SELECT code, category FROM category";
$result=mysqli_query($id,$strSQL);
?>
<tr>
    <td>Category Code</td>
    <td>
        <select name="category_code">

        <?php
        while($row=mysqli_fetch_row($result))
        {
            echo "<option value='".$row[0]."'>".$row[1]."</option>";
        }
        ?>
        </select>
    </td>
</tr>
</table>
<input type="submit" name="save_button" value="SAVE">
<input type="reset" value="CLEAR">
</form>
<?php
mysqli_close($id);
?>
</body>
</html>