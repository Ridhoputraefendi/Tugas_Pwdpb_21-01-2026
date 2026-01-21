<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pemesanan</title>
    <style>
        body { font-family: Courier New; }
        .hasil {
            border: 2px solid #4a76a8;
            padding: 20px;
            width: 600px;
            margin: 30px auto;
        }
        pre {
            font-size: 14px;
            line-height: 1.5;
        }
        a { text-decoration: none; }
    </style>
</head>
<body>

<?php
$nama   = $_POST['nama'];
$kode   = $_POST['kode'];
$kelas  = $_POST['kelas'];
$jumlah = $_POST['jumlah'];

// Tentukan pesawat & harga
if ($kode == "GRD") {
    $pesawat = "Garuda";
    $harga = ($kelas == "Eksekutif") ? 1500000 :
             (($kelas == "Bisnis") ? 900000 : 500000);
}
elseif ($kode == "MPT") {
    $pesawat = "Merpati";
    $harga = ($kelas == "Eksekutif") ? 1200000 :
             (($kelas == "Bisnis") ? 800000 : 400000);
}
else {
    $pesawat = "Batavia";
    $harga = ($kelas == "Eksekutif") ? 1000000 :
             (($kelas == "Bisnis") ? 700000 : 300000);
}

$total = $harga * $jumlah;
?>

<div class="hasil">
<pre>
====================================================
 PEMESANAN TIKET ONLINE JAKARTA - MALAYSIA
====================================================
<?php
printf("%-15s : %s\n", "Nama", $nama);
printf("%-15s : %s\n", "Nama Pesawat", $pesawat);
printf("%-15s : %s\n", "Kelas", $kelas);
printf("%-15s : %s\n", "Harga Tiket", number_format($harga,0,',','.'));
printf("%-15s : %s\n", "Jumlah Tiket", $jumlah);
printf("%-15s : %s\n", "Total Bayar", number_format($total,0,',','.'));
?>
====================================================
</pre>

<center>
    <a href="form_tiket.php">← Kembali ke Form</a>
</center>
</div>


</body>
</html>
