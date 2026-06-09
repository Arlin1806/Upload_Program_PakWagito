<html>
<head>
<title>Read Category</title>
</head>

<body>

<?php

include 'connect.php';

$StrSQL="select code,category from category";

$result=mysqli_query($id,$StrSQL);

echo "<table border='1' cellpadding='5'>";

echo "<tr>";
echo "<th>Code</th>";
echo "<th>Category</th>";
echo "</tr>";

while($row=mysqli_fetch_row($result))
{
    echo "<tr>";
    echo "<td>$row[0]</td>";
    echo "<td>$row[1]</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($id);

?>

</body>
</html>