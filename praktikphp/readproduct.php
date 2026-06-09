<?php
include 'connect.php';
$sql = "SELECT
            product.code,
            product.name,
            product.price,
            category.category
        FROM product
        INNER JOIN category
        ON product.category_code = category.code";
$result=mysqli_query($id,$sql);
echo "<table border='1'>";
while($row=mysqli_fetch_row($result))
{
    echo "<tr>";
    echo "<td>$row[0]</td>";
    echo "<td>$row[1]</td>";
    echo "<td>$row[2]</td>";
    echo "<td>$row[3]</td>";
    echo "</tr>";
}
echo "</table>";
?>