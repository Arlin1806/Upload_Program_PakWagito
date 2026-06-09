<?php
$user=$_POST["user"];
$pass=$_POST["pass"];
if($user=="admin" && $pass=="12345")
{
echo "Login Berhasil";
}
else
{
echo "Login Gagal";
}
?>