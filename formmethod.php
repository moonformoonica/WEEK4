<html>
<head>
    <title>Form Method POST dan GET</title>
</head>
<body>
    <form action="action.php" method="POST">
        <p>
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" />
        </p>
        <p>
            <label>NIM:</label>
            <input type="number" name="nim" placeholder="Masukkan NIM" />
        </p>
        <p>
            <label>TTL:</label>
            <input type="text" name="ttl" placeholder="Masukkan TTL" />
        </p>
        <p>
            <label>No. HP:</label>
            <input type="number" name="no_hp" placeholder="Masukkan NO. HP" />
        </p>
        <p>
            <input type="submit" name="submit" value="login">
        </p>
    </form>
</body>
</html>