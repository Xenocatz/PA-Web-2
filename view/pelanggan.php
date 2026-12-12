<!DOCTYPE html>
<html lang="id">

<head>
    <title>Halaman Pelanggan - Servis Gadget</title>
    <link rel="stylesheet" href="view/style.css">
</head>

<body>
    <h1>Halaman Pelanggan</h1>
    <p><a href="index.php">Kembali ke Menu Utama</a></p>

    <h3>Ajukan Servis Baru</h3>
    <form method="POST" action="">
        <p>
            <label>Nama Lengkap:</label><br>
            <input type="text" name="nama" required>
        </p>

        <p>
            <label>Nomor HP:</label><br>
            <input type="text" name="no_hp" required>
        </p>

        <p>
            <label>Jenis Perangkat:</label><br>
            <select name="jenis_perangkat" required>
                <option value="Smartphone">Smartphone</option>
                <option value="Laptop">Laptop</option>
            </select>
        </p>

        <p>
            <label>Merk dan Tipe Perangkat:</label><br>
            <input type="text" name="merk_tipe" placeholder="Contoh: Asus VivoBook 14" required>
        </p>

        <p>
            <label>Keluhan Kerusakan:</label><br>
            <textarea name="keluhan" rows="3" cols="40" required></textarea>
        </p>

        <button type="submit" name="ajukan_servis">Kirim Pengajuan Servis</button>
    </form>

    <hr>

    <?php
    if ($detail_servis != null) {
    ?>
        <h3>Rincian Biaya Servis #<?php echo $detail_servis['id']; ?></h3>
        <p>
            <strong>Pelanggan:</strong> <?php echo $detail_servis['nama']; ?> - <?php echo $detail_servis['no_hp']; ?><br>
            <strong>Perangkat:</strong> <?php echo $detail_servis['jenis_perangkat']; ?> - <?php echo $detail_servis['merk_tipe']; ?><br>
            <strong>Keluhan:</strong> <?php echo $detail_servis['keluhan']; ?><br>
            <strong>Status:</strong> <?php echo strtoupper($detail_servis['status']); ?>
        </p>

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Sparepart Digunakan</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($rincian_sparepart) > 0) {
                    $no_part = 1;
                    while ($part = mysqli_fetch_array($rincian_sparepart)) {
                ?>
                        <tr>
                            <td><?php echo $no_part; ?></td>
                            <td><?php echo $part['nama_sparepart']; ?></td>
                            <td>Rp <?php echo $part['harga']; ?></td>
                            <td><?php echo $part['jumlah']; ?></td>
                            <td>Rp <?php echo $part['subtotal']; ?></td>
                        </tr>
                    <?php
                        $no_part = $no_part + 1;
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="5">Belum ada penggantian sparepart.</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <p>
            <strong>Biaya Jasa Mekanik:</strong> Rp <?php echo $detail_servis['biaya_jasa']; ?><br>
            <strong>Total Biaya Keseluruhan:</strong> Rp <?php echo $detail_servis['total_biaya']; ?>
        </p>
        <p><a href="index.php?page=pelanggan">Tutup Rincian</a></p>
        <hr>
    <?php
    }
    ?>

    <h3>Pantau Status Servis</h3>
    <form method="GET" action="index.php">
        <input type="hidden" name="page" value="pelanggan">
        <input type="text" name="cari" placeholder="Cari nama, no HP, atau perangkat..." value="<?php echo $cari; ?>">
        <button type="submit">Cari</button>
        <a href="index.php?page=pelanggan">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Pelanggan</th>
                <th>Perangkat</th>
                <th>Keluhan</th>
                <th>Status</th>
                <th>Total Biaya</th>
                <th>Rincian</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($daftar_servis) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_array($daftar_servis)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $row['tanggal_masuk']; ?></td>
                        <td><?php echo $row['nama']; ?></td>
                        <td><?php echo $row['jenis_perangkat']; ?> - <?php echo $row['merk_tipe']; ?></td>
                        <td><?php echo $row['keluhan']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>Rp <?php echo $row['total_biaya']; ?></td>
                        <td>
                            <a href="index.php?page=pelanggan&detail_id=<?php echo $row['id']; ?>">Lihat Rincian</a>
                        </td>
                    </tr>
                <?php
                    $no = $no + 1;
                }
            } else {
                ?>
                <tr>
                    <td colspan="8">Data servis tidak ditemukan.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>

</html>