<html>
<head>
<title> Menggabungkan Dua String </title>
</head>
<body>
<?php
function gabungString($str1, $str2)
{
    $hasil = $str1 . $str2;
    return $hasil;
}
$output = gabungString("Halo ", "Dunia!");
echo $output;
?>
</body>
</html>