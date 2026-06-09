<html>
<body>

<?php
include 'connect.php';

if(isset($_POST['hapus']))
{
    $sql="delete from product where code=".$_POST['code'];

    if(mysqli_query($id,$sql))
        echo "Data berhasil dihapus";
    else
        echo "Gagal";
}
?>

<form method="post">
Kode Product :
<input type="text" name="code">
<input type="submit" name="hapus" value="DELETE">
</form>

</body>
</html>