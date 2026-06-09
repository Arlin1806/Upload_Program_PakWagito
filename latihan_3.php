<html>
<head>
<title> Menghitung Jumlah Vokal </title>
</head>
<body>
<?php
function hitungVokal($string)
{
    $jumlah = 0;
    $vokal = "aiueoAIUEO";
    for ($i = 0; $i < strlen($string); $i++) {
        $char = $string[$i];

        // Cek apakah karakter termasuk vokal
        if (strpos($vokal, $char) !== false) {
            $jumlah++;
        }
    }
    return $jumlah;
}
// Pemanggilan function
$teks = "Belajar php itu menyenangkan";
echo "Jumlah vokal: " . hitungVokal($teks);
?>
</body>
</html>