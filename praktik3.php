<html>
<body>
<?php
$tanda = array(
    "mohammad" => array(
        "fisika" => 35,
        "matematika" => 30,
        "chemistry" => 39
    ),
    "qadir" => array(
        "fisika" => 30,
        "matematika" => 32,
        "chemistry" => 29
    ),
    "zara" => array(
        "fisika" => 31,
        "matematika" => 22,
        "chemistry" => 39
    )
);
?>
<table border="1" cellpadding="10">
    <tr>
        <th>Nama Siswa</th>
        <th>Fisika</th>
        <th>Matematika</th>
        <th>Chemistry</th>
    </tr>
    <?php
    foreach ($tanda as $nama => $nilai) {
        echo "<tr>";
        echo "<td>$nama</td>";
        echo "<td>".$nilai['fisika']."</td>";
        echo "<td>".$nilai['matematika']."</td>";
        echo "<td>".$nilai['chemistry']."</td>";
        echo "</tr>";
    }
    ?>
</table>
</body>
</html>