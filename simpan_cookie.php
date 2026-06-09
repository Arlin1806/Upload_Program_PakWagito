<?php
setcookie("user",$_POST["nama"],time()+3600);
echo "Cookie berhasil disimpan";
?>