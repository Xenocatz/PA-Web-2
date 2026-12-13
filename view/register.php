<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelanggan Baru</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body class="auth-page">
    <h1>Pendaftaran Akun Pelanggan</h1>

    <?php
    if ($error != "") {
    ?>
        <p><strong><?php echo $error; ?></strong></p>
    <?php
    }
    ?>

    <form method="POST" action="index.php?page=proses_register">
        <p>
            <label>Nama Lengkap:</label><br>
            <input type="text" name="nama" required>
        </p>

        <p>
            <label>Nomor HP:</label><br>
            <input type="text" name="no_hp" required>
        </p>

        <p>
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </p>

        <p>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="index.php?page=login">Kembali ke Login</a></p>
</body>
</html>