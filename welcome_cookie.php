<?php
setcookie("nama", $_POST["name"], time()+3600);
setcookie("email", $_POST["email"], time()+3600);

echo "Cookie berhasil disimpan";
?>
<br>
<?php
echo "Nama : ".$_COOKIE["nama"]."<br>";
echo "Email : ".$_COOKIE["email"];
?>