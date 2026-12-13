<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Sparepart</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Kelola Data & Stok Sparepart</h1>
    <p>
        <a href="index.php?page=admin_dashboard">Daftar Servis</a> | 
        <a href="index.php?page=admin_mekanik">Kelola Mekanik</a> | 
        <a href="index.php?page=admin_sparepart">Kelola Sparepart</a> | 
        <a href="index.php?page=logout">Logout</a>
    </p>

    <hr>

    <?php
    if ($error != "") {
    ?>
        <p><strong><?php echo $error; ?></strong></p>
    <?php
    }
    ?>

    <?php
    if ($edit_data != null) {
    ?>
        <h3>Edit Sparepart</h3>
        <form method="POST" action="index.php?page=admin_edit_sparepart">
            <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <p>
                <label>Nama Sparepart:</label><br>
                <input type="text" name="nama_sparepart" value="<?php echo $edit_data['nama_sparepart']; ?>" required>
            </p>
            <p>
                <label>Kategori Device:</label><br>
                <select name="jenis_device" required>
                    <option value="smartphone" <?php if ($edit_data['jenis_device'] == 'smartphone') { echo 'selected'; } ?>>Smartphone</option>
                    <option value="laptop" <?php if ($edit_data['jenis_device'] == 'laptop') { echo 'selected'; } ?>>Laptop</option>
                </select>
            </p>
            <p>
                <label>Stok:</label><br>
                <input type="number" name="stok" value="<?php echo $edit_data['stok']; ?>" min="0" required>
            </p>
            <p>
                <label>Harga Satuan:</label><br>
                <input type="number" name="harga" value="<?php echo $edit_data['harga']; ?>" min="0" required>
            </p>
            <button type="submit">Simpan Perubahan</button>
            <a href="index.php?page=admin_sparepart">Batal</a>
        </form>
    <?php
    } else {
    ?>
        <h3>Tambah Sparepart Baru</h3>
        <form method="POST" action="index.php?page=admin_tambah_sparepart">
            <p>
                <label>Nama Sparepart:</label><br>
                <input type="text" name="nama_sparepart" required>
            </p>
            <p>
                <label>Kategori Device:</label><br>
                <select name="jenis_device" required>
                    <option value="smartphone">Smartphone</option>
                    <option value="laptop">Laptop</option>
                </select>
            </p>
            <p>
                <label>Stok Awal:</label><br>
                <input type="number" name="stok" value="0" min="0" required>
            </p>
            <p>
                <label>Harga Satuan:</label><br>
                <input type="number" name="harga" value="0" min="0" required>
            </p>
            <button type="submit">Tambah Sparepart</button>
        </form>
    <?php
    }
    ?>

    <hr>

    <h3>Daftar Stok Sparepart</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Sparepart</th>
                <th>Kategori Device</th>
                <th>Stok</th>
                <th>Harga</th>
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
                        <td><?php echo $sp['nama_sparepart']; ?></td>
                        <td><?php echo $sp['jenis_device']; ?></td>
                        <td><?php echo $sp['stok']; ?></td>
                        <td>Rp <?php echo $sp['harga']; ?></td>
                        <td>
                            <a href="index.php?page=admin_sparepart&edit=<?php echo $sp['id']; ?>">Edit</a> | 
                            <a href="index.php?page=admin_hapus_sparepart&id=<?php echo $sp['id']; ?>" onclick="return confirm('Yakin ingin menghapus sparepart ini?')">Hapus</a>
                        </td>
                    </tr>
            <?php
                    $no = $no + 1;
                }
            } else {
            ?>
                <tr>
                    <td colspan="6">Belum ada data sparepart.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>