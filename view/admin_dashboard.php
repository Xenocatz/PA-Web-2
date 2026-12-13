<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Dashboard Admin - <?php echo $_SESSION['nama']; ?></h1>
    <p>
        <a href="index.php?page=admin_dashboard">Daftar Servis</a> | 
        <a href="index.php?page=admin_mekanik">Kelola Mekanik</a> | 
        <a href="index.php?page=admin_sparepart">Kelola Sparepart</a> | 
        <a href="index.php?page=logout">Logout</a>
    </p>

    <hr>

    <h3>Daftar Semua Pengajuan Servis</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Device</th>
                <th>Keluhan</th>
                <th>Foto</th>
                <th>Penugasan Mekanik</th>
                <th>Total Biaya</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($daftar_servis) > 0) {
                $no = 1;
                while ($data = mysqli_fetch_array($daftar_servis)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data['tanggal_masuk']; ?></td>
                        <td>
                            <?php echo $data['nama_pelanggan']; ?><br>
                            HP: <?php echo $data['hp_pelanggan']; ?>
                        </td>
                        <td>
                            <strong><?php echo $data['jenis_device']; ?></strong><br>
                            <?php echo $data['merk_tipe']; ?>
                        </td>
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
                        <td>
                            <?php
                            if ($data['status'] == 'menunggu' || $data['status'] == 'diproses') {
                            ?>
                                <form method="POST" action="index.php?page=admin_pilih_mekanik">
                                    <input type="hidden" name="servis_id" value="<?php echo $data['id']; ?>">
                                    <select name="mekanik_id" required>
                                        <option value="">-- Pilih Mekanik --</option>
                                        <?php
                                        for ($i = 0; $i < count($list_mekanik); $i++) {
                                            $m = $list_mekanik[$i];
                                        ?>
                                            <option value="<?php echo $m['id']; ?>" <?php if ($data['mekanik_id'] == $m['id']) { echo 'selected'; } ?>>
                                                <?php echo $m['nama']; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                    <button type="submit">Tetapkan</button>
                                </form>
                            <?php
                            } else {
                                echo $data['nama_mekanik'];
                            }
                            ?>
                        </td>
                        <td>Rp <?php echo $data['total_biaya']; ?></td>
                        <td>
                            <?php echo $data['status']; ?>
                            <?php
                            if ($data['status'] == 'selesai') {
                            ?>
                                <form method="POST" action="index.php?page=admin_ubah_status">
                                    <input type="hidden" name="servis_id" value="<?php echo $data['id']; ?>">
                                    <input type="hidden" name="status" value="diambil">
                                    <button type="submit">Tandai Diambil</button>
                                </form>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
            <?php
                    $no = $no + 1;
                }
            } else {
            ?>
                <tr>
                    <td colspan="9">Belum ada pengajuan servis masuk.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>