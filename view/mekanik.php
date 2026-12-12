<!DOCTYPE html>
<html lang="id">

<head>
    <title>Halaman Mekanik - Daftar Servis</title>
    <link rel="stylesheet" href="view/style.css">
</head>

<body>
    <h1>Halaman Mekanik</h1>
    <p>
        <a href="index.php">Kembali ke Menu Utama</a> |
        <a href="index.php?page=sparepart">Kelola Stok Sparepart</a>
    </p>

    <hr>

    <h3>Daftar Antrean dan Riwayat Servis</h3>
    <form method="GET" action="index.php">
        <input type="hidden" name="page" value="mekanik">
        <input type="text" name="cari" placeholder="Cari pelanggan atau perangkat..." value="<?php echo $cari; ?>">

        <select name="status">
            <option value="">Semua Status</option>
            <option value="antre" <?php if ($status_filter == 'antre') {
                                        echo 'selected';
                                    } ?>>Antre</option>
            <option value="diproses" <?php if ($status_filter == 'diproses') {
                                            echo 'selected';
                                        } ?>>Diproses</option>
            <option value="selesai" <?php if ($status_filter == 'selesai') {
                                        echo 'selected';
                                    } ?>>Selesai</option>
            <option value="diambil" <?php if ($status_filter == 'diambil') {
                                        echo 'selected';
                                    } ?>>Diambil</option>
        </select>

        <button type="submit">Filter</button>
        <a href="index.php?page=mekanik">Reset</a>
    </form>

    <br>

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Masuk</th>
                <th>Pelanggan</th>
                <th>No HP</th>
                <th>Perangkat</th>
                <th>Keluhan</th>
                <th>Biaya Jasa</th>
                <th>Total Biaya</th>
                <th>Status</th>
                <th>Aksi</th>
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
                        <td><?php echo $row['no_hp']; ?></td>
                        <td><?php echo $row['jenis_perangkat']; ?> - <?php echo $row['merk_tipe']; ?></td>
                        <td><?php echo $row['keluhan']; ?></td>
                        <td>Rp <?php echo $row['biaya_jasa']; ?></td>
                        <td>Rp <?php echo $row['total_biaya']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <a href="index.php?page=mekanik_detail&id=<?php echo $row['id']; ?>">Proses / Sparepart</a> |
                            <a href="index.php?page=mekanik&hapus_id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus servis ini? Stok sparepart yang terpakai akan dikembalikan.')">Hapus</a>
                        </td>
                    </tr>
                <?php
                    $no = $no + 1;
                }
            } else {
                ?>
                <tr>
                    <td colspan="10">Belum ada data servis.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>

</html>