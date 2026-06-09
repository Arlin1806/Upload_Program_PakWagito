<html>
<body>
<?php
$A = [
    [1, 2],
    [3, 4]
];
$B = [
    [5, 6],
    [7, 8]
];
$hasil = [];

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $hasil[$i][$j] = $A[$i][$j] - $B[$i][$j];
    }
}
echo "<b>Hasil Pengurangan:</b><br>";
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $hasil[$i][$j] . " ";
    }
    echo "<br>";
}
?>
</body>
</html>