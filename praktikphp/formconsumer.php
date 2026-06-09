<?php
include 'connect.php';
?>
<h2>INPUT CONSUMER</h2>
<form action="saveconsumer.php" method="POST">
Nama :
<input type="text" name="name"><br><br>
Alamat :
<input type="text" name="address"><br><br>
Telepon :
<input type="text" name="phone"><br><br>
<input type="submit" value="SAVE">
<input type="reset" value="CLEAR">
</form>