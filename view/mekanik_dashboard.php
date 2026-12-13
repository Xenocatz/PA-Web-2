<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mekanik</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Dashboard Mekanik - <?php echo $_SESSION['nama']; ?></h1>
    <p><a href="index.php?page=logout">Logout</a></p>

    <hr>

    <h3>Daftar Tugas Servis Anda</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Pelanggan</th>
                <th>Kategori</th>
                <th>Merk / Tipe</th>
                <th>Keluhan</th>
                <th>Foto</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($daftar_tugas) > 0) {
                $no = 1;
                while ($data = mysqli_fetch_array($daftar_tugas)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data['tanggal_masuk']; ?></td>
                        <td>
                            <?php echo $data['nama_pelanggan']; ?><br>
                            HP: <?php echo $data['hp_pelanggan']; ?>
                        </td>
                        <td><?php echo $data['jenis_device']; ?></td>
                        <td><?php echo $data['merk_tipe']; ?></td>
                        <td><?php echo $data['keluhan']; ?></td>
                        <td>
                            <?php
                            if ($data['foto_device'] != "") {
                            ?>
                                <img src="uploads/<?php echo $data['foto_device']; ?>" width="80" alt="Foto Device">
                            <?php
                            } else {
                                echo "Tidak ada";
                            }
                            ?>
                        </td>
                        <td>Rp <?php echo $data['total_biaya']; ?></td>
                        <td><?php echo $data['status']; ?></td>
                        <td>
                            <a href="index.php?page=mekanik_kerjakan&id=<?php echo $data['id']; ?>">Kerjakan / Detail</a>
                        </td>
                    </tr>
            <?php
                    $no = $no + 1;
                }
            } else {
            ?>
                <tr>
                    <td colspan="10">Belum ada tugas servis yang diberikan kepada Anda.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>