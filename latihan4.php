<html>
<body>
<?php
$product = [
    ["code"=>1, "name"=>"Pensil 2B", "price"=>1000, "code_category"=>1],
    ["code"=>2, "name"=>"Buku Gambar", "price"=>5000, "code_category"=>2],
    ["code"=>3, "name"=>"Buku Tulis", "price"=>10000, "code_category"=>2]
];

foreach ($product as $p) {
    echo "Kode: ".$p['code']."<br>";
    echo "Nama: ".$p['name']."<br>";
    echo "Harga: ".$p['price']."<br>";
    echo "Kategori: ".$p['code_category']."<br><br>";
}
?>
</body>
</html>