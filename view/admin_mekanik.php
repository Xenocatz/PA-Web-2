<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Mekanik</title>
    <link rel="stylesheet" href="view/style.css">
</head>
<body>
    <h1>Kelola Data Mekanik</h1>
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
        <h3>Edit Data Mekanik</h3>
        <form method="POST" action="index.php?page=admin_edit_mekanik">
            <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
            <p>
                <label>Nama Mekanik:</label><br>
                <input type="text" name="nama" value="<?php echo $edit_data['nama']; ?>" required>
            </p>
            <p>
                <label>Nomor HP:</label><br>
                <input type="text" name="no_hp" value="<?php echo $edit_data['no_hp']; ?>" required>
            </p>
            <p>
                <label>Username:</label><br>
                <input type="text" name="username" value="<?php echo $edit_data['username']; ?>" required>
            </p>
            <p>
                <label>Password:</label><br>
                <input type="text" name="password" value="<?php echo $edit_data['password']; ?>" required>
            </p>
            <button type="submit">Simpan Perubahan</button>
            <a href="index.php?page=admin_mekanik">Batal</a>
        </form>
    <?php
    } else {
    ?>
        <h3>Tambah Mekanik Baru</h3>
        <form method="POST" action="index.php?page=admin_tambah_mekanik">
            <p>
                <label>Nama Mekanik:</label><br>
                <input type="text" name="nama" required>
            </p>
            <p>
                <label>Nomor HP:</label><br>
                <input type="text" name="no_hp" required>
            </p>
            <p>
                <label>Username:</label><br>
                <input type="text" name="username" required>
            </p>
            <p>
                <label>Password:</label><br>
                <input type="text" name="password" required>
            </p>
            <button type="submit">Tambah Mekanik</button>
        </form>
    <?php
    }
    ?>

    <hr>

    <h3>Daftar Mekanik</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Mekanik</th>
                <th>Nomor HP</th>
                <th>Username</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($daftar_mekanik) > 0) {
                $no = 1;
                while ($m = mysqli_fetch_array($daftar_mekanik)) {
            ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $m['nama']; ?></td>
                        <td><?php echo $m['no_hp']; ?></td>
                        <td><?php echo $m['username']; ?></td>
                        <td><?php echo $m['password']; ?></td>
                        <td>
                            <a href="index.php?page=admin_mekanik&edit=<?php echo $m['id']; ?>">Edit</a> | 
                            <a href="index.php?page=admin_hapus_mekanik&id=<?php echo $m['id']; ?>" onclick="return confirm('Yakin ingin menghapus mekanik ini?')">Hapus</a>
                        </td>
                    </tr>
            <?php
                    $no = $no + 1;
                }
            } else {
            ?>
                <tr>
                    <td colspan="6">Belum ada data mekanik.</td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</body>
</html>