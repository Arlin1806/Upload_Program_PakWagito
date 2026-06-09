<html>
<head>
<title> Menampilkan Bilangan Ganjil </title>
</head>
<body>
<?php
function tampilGanjil($awal, $akhir)
{
    for ($i = $awal; $i <= $akhir; $i++) {
        if ($i % 2 != 0) {
            echo $i . " ";
        }
    }
}
// Pemanggilan function
tampilGanjil(1, 20);
?>
</body>
</html>