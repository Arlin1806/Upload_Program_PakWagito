<?php
include 'connect.php';
?>
<h2>INPUT SALE</h2>
<form action="savesale.php" method="POST">
Tanggal :
<input type="date" name="sale_date"><br><br>
Consumer :
<select name="consumer_code">
<?php
$sql="SELECT code,name FROM consumer";
$result=mysqli_query($id,$sql);
while($row=mysqli_fetch_row($result))
{
    echo "<option value='".$row[0]."'>".$row[1]."</option>";
}
?>
</select>
<br><br>
Product :
<select name="product_code">
<?php
$sql="SELECT code,name FROM product";
$result=mysqli_query($id,$sql);
while($row=mysqli_fetch_row($result))
{
    echo "<option value='".$row[0]."'>".$row[1]."</option>";
}
?>
</select>
<br><br>
Qty :
<input type="text" name="qty">
<br><br>
<input type="submit" value="SAVE">
</form>