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
// Perkalian matriks
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $hasil[$i][$j] = 0;
        for ($k = 0; $k < 2; $k++) {
            $hasil[$i][$j] += $A[$i][$k] * $B[$k][$j];
        }
    }
}
echo "<b>Hasil Perkalian:</b><br>";
for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        echo $hasil[$i][$j] . " ";
    }
    echo "<br>";
}
?>
</body>
</html>