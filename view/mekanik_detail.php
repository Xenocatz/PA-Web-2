<!DOCTYPE html>
<html lang="id">

<head>
    <title>Proses Servis & Input Sparepart</title>
    <link rel="stylesheet" href="view/style.css">
</head>

<body>
    <h1>Proses Perbaikan dan Input Sparepart</h1>
    <p><a href="index.php?page=mekanik">Kembali ke Daftar Servis Mekanik</a></p>

    <h3>Informasi Perangkat</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <td><strong>Pelanggan</strong></td>
            <td><?php echo $servis['nama']; ?> - <?php echo $servis['no_hp']; ?></td>
        </tr>
        <tr>
            <td><strong>Jenis & Tipe</strong></td>
            <td><?php echo $servis['jenis_perangkat']; ?> - <?php echo $servis['merk_tipe']; ?></td>
        </tr>
        <tr>
            <td><strong>Keluhan</strong></td>
            <td><?php echo $servis['keluhan']; ?></td>
        </tr>
        <tr>
            <td><strong>Tanggal Masuk</strong></td>
            <td><?php echo $servis['tanggal_masuk']; ?></td>
        </tr>
    </table>

    <hr>

    <h3>1. Update Status dan Biaya Jasa</h3>
    <form method="POST" action="index.php?page=mekanik_detail&id=<?php echo $servis['id']; ?>">
        <p>
            <label>Status Pengerjaan:</label><br>
            <select name="status">
                <option value="antre" <?php if ($servis['status'] == 'antre') {
                                            echo 'selected';
                                        } ?>>Antre</option>
                <option value="diproses" <?php if ($servis['status'] == 'diproses') {
                                                echo 'selected';
                                            } ?>>Diproses</option>
                <option value="selesai" <?php if ($servis['status'] == 'selesai') {
                                            echo 'selected';
                                        } ?>>Selesai</option>
                <option value="diambil" <?php if ($servis['status'] == 'diambil') {
                                            echo 'selected';
                                        } ?>>Diambil</option>
            </select>
        </p>

        <p>
            <label>Biaya Jasa Mekanik:</label><br>
            <input type="number" name="biaya_jasa" value="<?php echo $servis['biaya_jasa']; ?>" required>
        </p>

        <button type="submit" name="update_servis">Simpan Status & Jasa</button>
    </form>

    <hr>

    <h3>2. Tambahkan Sparepart yang Digunakan</h3>
    <form method="POST" action="index.php?page=mekanik_detail&id=<?php echo $servis['id']; ?>">
        <p>
            <label>Pilih Sparepart Kategori <?php echo $servis['jenis_perangkat']; ?>:</label><br>
            <select name="sparepart_id" required>
                <option value="">-- Pilih Sparepart --</option>
                <?php
                while ($sp = mysqli_fetch_array($daftar_sparepart_tersedia)) {
                ?>
                    <option value="<?php echo $sp['id']; ?>">
                        <?php echo $sp['nama_sparepart']; ?> - Rp <?php echo $sp['harga']; ?> - Stok: <?php echo $sp['stok']; ?>
                    </option>
                <?php
                }
                ?>
            </select>
        </p>

        <p>
            <label>Jumlah Pakai:</label><br>
            <input type="number" name="jumlah" value="1" min="1" required>
        </p>

        <button type="submit" name="tambah_sparepart">Tambah Sparepart</button>
    </form>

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
            if (mysqli_num_rows($rincian_sparepart) > 0) {
                $no = 1;
                while ($detail = mysqli_fetch_array($rincian_sparepart)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $detail['nama_sparepart']; ?></td>
                        <td>Rp <?php echo $detail['harga']; ?></td>
                        <td><?php echo $detail['jumlah']; ?></td>
                        <td>Rp <?php echo $detail['subtotal']; ?></td>
                        <td>
                            <a href="index.php?page=mekanik_detail&id=<?php echo $servis['id']; ?>&hapus_part=<?php echo $detail['id']; ?>" onclick="return confirm('Hapus sparepart ini? Stok akan dikembalikan.')">Hapus</a>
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

    <p>
        <strong>Total Biaya Servis Saat Ini: Rp <?php echo $servis['total_biaya']; ?></strong>
    </p>
</body>

</html>