<html>
<body>
<?php
$category = [
    ["code"=>1, "name"=>"pensil"],
    ["code"=>2, "name"=>"buku"]
];

foreach ($category as $c) {
    echo "Kode: ".$c['code']." - ".$c['name']."<br>";
}
?>
</body>
</html>