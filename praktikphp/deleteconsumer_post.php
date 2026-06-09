<html>
<body>

<form method="post">
ID Consumer :
<input type="text" name="id_consumer">
<input type="submit" name="hapus" value="DELETE">
</form>

<?php
include 'connect.php';

if(isset($_POST['hapus']))
{
    $sql="delete from consumer
          where id_consumer=".$_POST['id_consumer'];

    if(mysqli_query($id,$sql))
        echo "Data berhasil dihapus";
    else
        echo "Gagal";
}
?>

</body>
</html>