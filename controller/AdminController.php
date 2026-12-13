<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php?page=login");
    exit;
}

if ($page == 'admin_dashboard') {
    $daftar_servis = getAllServis($conn);
    $query_mekanik = getAllMekanik($conn);

    $list_mekanik = array();
    while ($m = mysqli_fetch_array($query_mekanik)) {
        $list_mekanik[] = $m;
    }

    include 'view/admin_dashboard.php';

} elseif ($page == 'admin_pilih_mekanik') {
    $servis_id  = $_POST['servis_id'];
    $mekanik_id = $_POST['mekanik_id'];

    if ($mekanik_id != "") {
        pilihMekanikServis($conn, $servis_id, $mekanik_id);
    }

    header("Location: index.php?page=admin_dashboard");
    exit;

} elseif ($page == 'admin_ubah_status') {
    $servis_id = $_POST['servis_id'];
    $status    = $_POST['status'];

    ubahStatusServis($conn, $servis_id, $status);

    header("Location: index.php?page=admin_dashboard");
    exit;

} elseif ($page == 'admin_mekanik') {
    $error = "";
    $edit_data = null;

    if (isset($_GET['edit'])) {
        $edit_data = getMekanikById($conn, $_GET['edit']);
    }

    $daftar_mekanik = getAllMekanik($conn);
    include 'view/admin_mekanik.php';

} elseif ($page == 'admin_tambah_mekanik') {
    $nama     = $_POST['nama'];
    $no_hp    = $_POST['no_hp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (cekUsername($conn, $username)) {
        $error = "Username sudah digunakan, silakan pilih username lain.";
        $edit_data = null;
        $daftar_mekanik = getAllMekanik($conn);
        include 'view/admin_mekanik.php';
    } else {
        tambahMekanik($conn, $nama, $username, $password, $no_hp);
        header("Location: index.php?page=admin_mekanik");
        exit;
    }

} elseif ($page == 'admin_edit_mekanik') {
    $id       = $_POST['id'];
    $nama     = $_POST['nama'];
    $no_hp    = $_POST['no_hp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    editMekanik($conn, $id, $nama, $username, $password, $no_hp);
    header("Location: index.php?page=admin_mekanik");
    exit;

} elseif ($page == 'admin_hapus_mekanik') {
    if (isset($_GET['id'])) {
        hapusMekanik($conn, $_GET['id']);
    }
    header("Location: index.php?page=admin_mekanik");
    exit;

} elseif ($page == 'admin_sparepart') {
    $error = "";
    $edit_data = null;

    if (isset($_GET['edit'])) {
        $edit_data = getSparepartById($conn, $_GET['edit']);
    }

    $daftar_sparepart = getAllSparepart($conn);
    include 'view/admin_sparepart.php';

} elseif ($page == 'admin_tambah_sparepart') {
    $nama_sparepart = $_POST['nama_sparepart'];
    $jenis_device   = $_POST['jenis_device'];
    $stok           = $_POST['stok'];
    $harga          = $_POST['harga'];

    tambahSparepart($conn, $nama_sparepart, $jenis_device, $stok, $harga);
    header("Location: index.php?page=admin_sparepart");
    exit;

} elseif ($page == 'admin_edit_sparepart') {
    $id             = $_POST['id'];
    $nama_sparepart = $_POST['nama_sparepart'];
    $jenis_device   = $_POST['jenis_device'];
    $stok           = $_POST['stok'];
    $harga          = $_POST['harga'];

    editSparepart($conn, $id, $nama_sparepart, $jenis_device, $stok, $harga);
    header("Location: index.php?page=admin_sparepart");
    exit;

} elseif ($page == 'admin_hapus_sparepart') {
    if (isset($_GET['id'])) {
        $hapus = hapusSparepart($conn, $_GET['id']);
        if (!$hapus) {
            $error = "Sparepart tidak dapat dihapus karena sudah tercatat pada riwayat servis.";
            $edit_data = null;
            $daftar_sparepart = getAllSparepart($conn);
            include 'view/admin_sparepart.php';
            exit;
        }
    }
    header("Location: index.php?page=admin_sparepart");
    exit;
}
?>