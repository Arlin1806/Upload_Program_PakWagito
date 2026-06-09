<html>
<head>
<title> Menampilkan Bilangan Kelipatan </title>
</head>
<body>
<?php
function tampilKelipatan($awal, $akhir, $kelipatan)
{
    for ($i = $awal; $i <= $akhir; $i++) {
        if ($i % $kelipatan == 0) {
            echo $i . " ";
        }
    }
}
// Pemanggilan function
tampilKelipatan(1, 50, 5);
?>
</body>
</html>