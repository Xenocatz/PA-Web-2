<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Servis Smartphone & Laptop</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body class="auth-page">
    <h1>Login Sistem Servis</h1>
    <p class="auth-subtitle">Sistem layanan servis smartphone dan laptop untuk pengajuan perbaikan, pemantauan status pengerjaan, serta pengelolaan data servis dan sparepart.</p>

    <?php
    if ($error != "") {
    ?>
        <p><strong><?php echo $error; ?></strong></p>
    <?php
    }
    ?>

    <?php
    if ($sukses != "") {
    ?>
        <p><strong><?php echo $sukses; ?></strong></p>
    <?php
    }
    ?>

    <form method="POST" action="index.php?page=proses_login">
        <p>
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </p>

        <p>
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Login</button>
    </form>

    <p>Belum punya akun pelanggan? <a href="index.php?page=register">Daftar di sini</a></p>
</body>
</html>