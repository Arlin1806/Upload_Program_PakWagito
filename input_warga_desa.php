<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Desa</title>
    <style>
        body { font-family: Arial; }
        .form-group { margin-bottom: 10px; }
        label { display: inline-block; width: 100px; }
        table { border-collapse: collapse; width: 50%; margin-top: 20px; }
        table, th, td { border: 1px solid black; padding: 8px; }
    </style>
</head>
<body>

<h2>Input Data Warga Desa Sukamakmur</h2>
<!-- Form untuk menentukan berapa warga yang akan diinput -->
<form method="GET" action="">
    <label>Jumlah Warga:</label>
    <input type="number" name="jumlah" value="<?= isset($_GET['jumlah']) ? $_GET['jumlah'] : 1 ?>" min="1" max="10">
    <input type="submit" value="Buat Form">
</form>

<hr>

<?php
// 1. FUNGSI: Menghitung umur berdasarkan tahun lahir
function hitungUmur($tahun_lahir) {
    return date("Y") - $tahun_lahir;
}

// Mengambil jumlah form dari GET
$jumlah_warga = isset($_GET['jumlah']) ? $_GET['jumlah'] : 1;

if ($jumlah_warga > 0) {
    echo "<form method='POST' action=''>";
    
    // 2. LOOPING (FOR): Membuat form input sesuai jumlah
    for ($i = 1; $i <= $jumlah_warga; $i++) {
		echo "<h3>Warga $i</h3>";
        echo "<div class='form-group'><label>NIK:</label><input type='text' name='nik[]' required></div>";
        echo "<div class='form-group'><label>Nama:</label><input type='text' name='nama[]' required></div>";
        echo "<div class='form-group'><label>Tahun Lahir:</label><input type='number' name='tahun[]' required></div>";
        echo "<hr>";
    }
    
    echo "<input type='submit' name='simpan' value='Simpan Semua Data'>";
    echo "</form>";
}

// 3. PROSES FORM: Menampilkan hasil setelah disubmit
if (isset($_POST['simpan'])) {
    echo "<h3>Data yang Berhasil Disimpan:</h3>";
    echo "<table>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Umur</th>
            </tr>";
			
	// 4. LOOPING (FOREACH): Memproses array data yang dikirim
    foreach ($_POST['nik'] as $index => $nik) {
        $nama = $_POST['nama'][$index];
        $tahun = $_POST['tahun'][$index];
        $umur = hitungUmur($tahun); // Memanggil fungsi

        echo "<tr>
                <td>$nik</td>
                <td>$nama</td>
                <td>$umur Tahun</td>
              </tr>";
    }
    echo "</table>";
}
?>

</body>
</html>