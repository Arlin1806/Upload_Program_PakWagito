<html>
<head>
<title> Ubah Konsonan Menjadi Kapital </title>
</head>
<body>
<?php
function ubahKonsonanKapital($string)
{
    $hasil = "";
    $vokal = "aiueoAIUEO";
    for ($i = 0; $i < strlen($string); $i++) {
        $char = $string[$i];
        // Cek apakah huruf dan bukan vokal
        if (ctype_alpha($char) && strpos($vokal, $char) === false) {
            $hasil .= strtoupper($char); // ubah konsonan jadi kapital
        } else {
            $hasil .= $char; // biarkan selain konsonan
        }
    }
    return $hasil;
}
// Pemanggilan function
$teks = "Belajar php itu menyenangkan";
echo ubahKonsonanKapital($teks);
?>
</body>
</html>