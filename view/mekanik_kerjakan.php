<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengerjaan Servis</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Pengerjaan Servis Device</h1>
    <p><a href="index.php?page=mekanik_dashboard">Kembali ke Daftar Tugas</a></p>

    <?php
    if ($error != "") {
    ?>
        <p><strong><?php echo $error; ?></strong></p>
    <?php
    }
    ?>

    <h3>Informasi Perangkat</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>Pelanggan</th>
            <td><?php echo $servis['nama_pelanggan']; ?> - <?php echo $servis['hp_pelanggan']; ?></td>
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
    </table>

    <hr>

    <h3>Tambah Sparepart yang Digunakan</h3>
    <?php
    if ($servis['status'] != 'diambil') {
    ?>
        <form method="POST" action="index.php?page=mekanik_tambah_sparepart">
            <input type="hidden" name="servis_id" value="<?php echo $servis['id']; ?>">

            <p>
                <label>Pilih Sparepart Kategori <?php echo $servis['jenis_device']; ?>:</label><br>
                <select name="sparepart_id" required>
                    <option value="">-- Pilih Sparepart --</option>
                    <?php
                    while ($sp = mysqli_fetch_array($pilihan_sparepart)) {
                    ?>
                        <option value="<?php echo $sp['id']; ?>">
                            <?php echo $sp['nama_sparepart']; ?> - Rp <?php echo $sp['harga']; ?> (Stok: <?php echo $sp['stok']; ?>)
                        </option>
                    <?php
                    }
                    ?>
                </select>
            </p>

            <p>
                <label>Jumlah:</label><br>
                <input type="number" name="jumlah" value="1" min="1" required>
            </p>

            <button type="submit">Tambahkan Sparepart</button>
        </form>
    <?php
    } else {
    ?>
        <p>Perangkat sudah diambil pelanggan, data sparepart tidak dapat diubah.</p>
    <?php
    }
    ?>

    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sparepart</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($sparepart_terpakai) > 0) {
                $no = 1;
                while ($item = mysqli_fetch_array($sparepart_terpakai)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $item['nama_sparepart']; ?></td>
                        <td>Rp <?php echo $item['harga']; ?></td>
                        <td><?php echo $item['jumlah']; ?></td>
                        <td>Rp <?php echo $item['subtotal']; ?></td>
                        <td>
                            <?php
                            if ($servis['status'] != 'diambil') {
                            ?>
                                <a href="index.php?page=mekanik_hapus_sparepart&detail_id=<?php echo $item['id']; ?>&servis_id=<?php echo $servis['id']; ?>" onclick="return confirm('Hapus sparepart ini dan kembalikan stok?')">Hapus</a>
                            <?php
                            } else {
                                echo "-";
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
                    <td colspan="6">Belum ada sparepart yang ditambahkan.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <hr>

    <h3>Biaya Jasa dan Status Pengerjaan</h3>
    <form method="POST" action="index.php?page=mekanik_simpan_servis">
        <input type="hidden" name="servis_id" value="<?php echo $servis['id']; ?>">

        <p>
            <label>Biaya Jasa Servis:</label><br>
            <input type="number" name="biaya_jasa" value="<?php echo $servis['biaya_jasa']; ?>" min="0" required>
        </p>

        <p>
            <label>Status Pengerjaan:</label><br>
            <select name="status">
                <option value="diproses" <?php if ($servis['status'] == 'diproses') { echo 'selected'; } ?>>Diproses</option>
                <option value="selesai" <?php if ($servis['status'] == 'selesai') { echo 'selected'; } ?>>Selesai</option>
            </select>
        </p>

        <p>
            <strong>Total Biaya Keseluruhan Saat Ini:</strong> Rp <?php echo $servis['total_biaya']; ?>
        </p>

        <?php
        if ($servis['status'] != 'diambil') {
        ?>
            <button type="submit">Simpan Pengerjaan</button>
        <?php
        }
        ?>
    </form>
</body>
</html>