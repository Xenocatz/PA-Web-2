<!DOCTYPE html>
<html lang="id">

<head>
    <title>Kelola Stok Sparepart</title>
    <link rel="stylesheet" href="view/style.css">
</head>

<body>
    <h1>Kelola Stok Sparepart</h1>
    <p><a href="index.php?page=mekanik">Kembali ke Halaman Mekanik</a></p>

    <h3>Tambah Sparepart Baru</h3>
    <form method="POST" action="index.php?page=sparepart">
        <p>
            <label>Nama Sparepart:</label><br>
            <input type="text" name="nama_sparepart" required>
        </p>

        <p>
            <label>Kategori Perangkat:</label><br>
            <select name="kategori">
                <option value="Smartphone">Smartphone</option>
                <option value="Laptop">Laptop</option>
            </select>
        </p>

        <p>
            <label>Harga Satuan:</label><br>
            <input type="number" name="harga" required>
        </p>

        <p>
            <label>Stok Awal:</label><br>
            <input type="number" name="stok" value="1" required>
        </p>

        <button type="submit" name="simpan_sparepart">Simpan Sparepart</button>
    </form>

    <hr>

    <h3>Daftar Stok Sparepart</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Nama Sparepart</th>
                <th>Harga</th>
                <th>Sisa Stok</th>
                <th>Restok Cepat</th>
                <th>Aksi</th>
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
                        <td><?php echo $sp['kategori']; ?></td>
                        <td><?php echo $sp['nama_sparepart']; ?></td>
                        <td>Rp <?php echo $sp['harga']; ?></td>
                        <td><?php echo $sp['stok']; ?></td>
                        <td>
                            <form method="POST" action="index.php?page=sparepart">
                                <input type="hidden" name="id" value="<?php echo $sp['id']; ?>">
                                <input type="number" name="jumlah_tambah" value="1" min="1">
                                <button type="submit" name="tambah_stok">+ Stok</button>
                            </form>
                        </td>
                        <td>
                            <a href="index.php?page=sparepart&hapus=<?php echo $sp['id']; ?>" onclick="return confirm('Yakin ingin menghapus sparepart ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php
                    $no = $no + 1;
                }
            } else {
                ?>
                <tr>
                    <td colspan="7">Data sparepart masih kosong.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>

</html>