<html>
    <head>
        <title>Tambah Barang Baru</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h1>Tambah Barang Baru</h1>
        <p><a href="index.php">Back</a></p>

        <form action="index.php" method="POST">
            <p>
                <label>Kode Barang:</label><br>
                <input type="text" name="kode_barang">
            </p>
            <p>
                <label>Merk Barang:</label><br>
                <input type="text" name="merk_barang">
            </p>
            <p>
                <label>Nama Barang:</label><br>
                <input type="text" name="nama_barang">
            </p>
            <p>
                <label>Tipe Barang:</label><br>
                <input type="text" name="tipe_barang">
            </p>
            <p>
                <label>Jumlah Barang:</label><br>
                <input type="number" name="jumlah_barang">
            </p>
            <p>
                <button type="submit">Simpan Barang</button>
            </p>
        </form>
    </body>
</html>