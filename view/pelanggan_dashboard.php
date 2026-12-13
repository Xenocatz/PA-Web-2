<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Halo, <?php echo $_SESSION['nama']; ?></h1>
    <p>
        <a href="index.php?page=ajukan_servis">+ Ajukan Servis Baru</a> | 
        <a href="index.php?page=logout">Logout</a>
    </p>

    <hr>

    <h3>Riwayat Servis Anda</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Kategori</th>
                <th>Merk / Tipe</th>
                <th>Foto Device</th>
                <th>Mekanik</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($riwayat_servis) > 0) {
                $no = 1;
                while ($data = mysqli_fetch_array($riwayat_servis)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data['tanggal_masuk']; ?></td>
                        <td><?php echo $data['jenis_device']; ?></td>
                        <td><?php echo $data['merk_tipe']; ?></td>
                        <td>
                            <?php
                            if ($data['foto_device'] != "") {
                            ?>
                                <img src="uploads/<?php echo $data['foto_device']; ?>" width="80" alt="Foto Device">
                            <?php
                            } else {
                                echo "Tidak ada foto";
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($data['nama_mekanik'] != "") {
                                echo $data['nama_mekanik'];
                            } else {
                                echo "Belum ditentukan";
                            }
                            ?>
                        </td>
                        <td>Rp <?php echo $data['total_biaya']; ?></td>
                        <td><?php echo $data['status']; ?></td>
                        <td>
                            <a href="index.php?page=pelanggan_detail_servis&id=<?php echo $data['id']; ?>">Detail</a>
                        </td>
                    </tr>
            <?php
                    $no = $no + 1;
                }
            } else {
            ?>
                <tr>
                    <td colspan="9">Anda belum memiliki riwayat pengajuan servis.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>