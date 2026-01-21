<!DOCTYPE html>
<html>
<head>
    <title>Tiket Online Jakarta - Malaysia</title>
    <style>
        body { font-family: Courier New; }
        .box {
            width: 500px;
            border: 2px solid #4a76a8;
            padding: 20px;
            margin: 30px auto;
        }
        h3 { text-align: center; }
        table { width: 100%; }
        td { padding: 4px; }
        .btn { padding: 5px 15px; }
    </style>
</head>
<body>

<div class="box">
    <h3>TIKET ONLINE JAKARTA - MALAYSIA</h3>

    <form method="post" action="proses_tiket.php">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Pilih Kode Pesawat</td>
                <td>
                    <select name="kode">
                        <option value="GRD">GRD</option>
                        <option value="MPT">MPT</option>
                        <option value="BTV">BTV</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Pilih Kelas</td>
                <td>
                    <input type="radio" name="kelas" value="Eksekutif" required> Eksekutif<br>
                    <input type="radio" name="kelas" value="Bisnis"> Bisnis<br>
                    <input type="radio" name="kelas" value="Ekonomi"> Ekonomi
                </td>
            </tr>
            <tr>
                <td>Jumlah Tiket</td>
                <td>
                    <select name="jumlah">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input class="btn" type="submit" value="SIMPAN">
                    <input class="btn" type="reset" value="BATAL">
                </td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>
