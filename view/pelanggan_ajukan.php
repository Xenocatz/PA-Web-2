<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Servis Baru</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Form Pengajuan Servis</h1>
    <p><a href="index.php?page=pelanggan_dashboard">Kembali ke Dashboard</a></p>

    <?php
    if ($error != "") {
    ?>
        <p><strong><?php echo $error; ?></strong></p>
    <?php
    }
    ?>

    <form method="POST" action="index.php?page=proses_ajukan_servis" enctype="multipart/form-data">
        <p>
            <label>Kategori Device:</label><br>
            <select name="jenis_device" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="smartphone">Smartphone</option>
                <option value="laptop">Laptop</option>
            </select>
        </p>

        <p>
            <label>Merk dan Tipe Device:</label><br>
            <input type="text" name="merk_tipe" placeholder="Contoh: Samsung Galaxy A54 / Asus VivoBook" required>
        </p>

        <p>
            <label>Keluhan / Kerusakan:</label><br>
            <textarea name="keluhan" rows="4" cols="40" required></textarea>
        </p>

        <p>
            <label>Foto Kondisi Device:</label><br>
            <input type="file" name="foto_device" accept="image/*" required>
        </p>

        <button type="submit">Kirim Pengajuan</button>
    </form>
</body>
</html>