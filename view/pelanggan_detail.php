<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Servis</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Detail Pengajuan Servis</h1>
    <p><a href="index.php?page=pelanggan_dashboard">Kembali ke Dashboard</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Tanggal Masuk</th>
            <td><?php echo $servis['tanggal_masuk']; ?></td>
        </tr>
        <tr>
            <th>Kategori Device</th>
            <td><?php echo $servis['jenis_device']; ?></td>
        </tr>
        <tr>
            <th>Merk / Tipe</th>
            <td><?php echo $servis['merk_tipe']; ?></td>
        </tr>
        <tr>
            <th>Keluhan</th>
            <td><?php echo $servis['keluhan']; ?></td>
        </tr>
        <tr>
            <th>Foto Device</th>
            <td>
                <?php
                if ($servis['foto_device'] != "") {
                ?>
                    <img src="uploads/<?php echo $servis['foto_device']; ?>" width="200" alt="Foto Device">
                <?php
                } else {
                    echo "Tidak ada foto";
                }
                ?>
            </td>
        </tr>
        <tr>
            <th>Mekanik Penanggung Jawab</th>
            <td>
                <?php
                if ($servis['nama_mekanik'] != "") {
                    echo $servis['nama_mekanik'];
                } else {
                    echo "Belum ditentukan";
                }
                ?>
            </td>
        </tr>
        <tr>
            <th>Status Pengerjaan</th>
            <td><?php echo $servis['status']; ?></td>
        </tr>
    </table>

    <hr>

    <h3>Rincian Sparepart yang Digunakan</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sparepart</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($daftar_sparepart) > 0) {
                $no = 1;
                while ($sp = mysqli_fetch_array($daftar_sparepart)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $sp['nama_sparepart']; ?></td>
                        <td>Rp <?php echo $sp['harga']; ?></td>
                        <td><?php echo $sp['jumlah']; ?></td>
                        <td>Rp <?php echo $sp['subtotal']; ?></td>
                    </tr>
            <?php
                    $no = $no + 1;
                }
            } else {
            ?>
                <tr>
                    <td colspan="5">Belum ada sparepart yang ditambahkan.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <p>
        <strong>Biaya Jasa:</strong> Rp <?php echo $servis['biaya_jasa']; ?><br>
        <strong>Total Biaya Keseluruhan:</strong> Rp <?php echo $servis['total_biaya']; ?>
    </p>
</body>
</html>