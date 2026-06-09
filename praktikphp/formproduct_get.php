<h1>INPUT PRODUCT</h1>
<form action="saveproduct_get.php" method="GET">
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
include 'connect.php';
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