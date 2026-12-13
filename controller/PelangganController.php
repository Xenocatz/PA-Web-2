<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'pelanggan') {
    header("Location: index.php?page=login");
    exit;
}

$pelanggan_id = $_SESSION['user_id'];

if ($page == 'pelanggan_dashboard') {
    $riwayat_servis = getServisByPelanggan($conn, $pelanggan_id);
    include 'view/pelanggan_dashboard.php';

} elseif ($page == 'ajukan_servis') {
    $error = "";
    include 'view/pelanggan_ajukan.php';

} elseif ($page == 'proses_ajukan_servis') {
    $jenis_device  = $_POST['jenis_device'];
    $merk_tipe     = $_POST['merk_tipe'];
    $keluhan       = $_POST['keluhan'];
    $tanggal_masuk = date('Y-m-d');
    $nama_foto     = "";

    if (isset($_FILES['foto_device']) && $_FILES['foto_device']['error'] == 0) {
        if (!is_dir('uploads')) {
            mkdir('uploads');
        }

        $nama_asli = $_FILES['foto_device']['name'];
        $tmp_file  = $_FILES['foto_device']['tmp_name'];
        $nama_foto = time() . "_" . $nama_asli;

        move_uploaded_file($tmp_file, "uploads/" . $nama_foto);
    }

    $simpan = tambahServis($conn, $pelanggan_id, $jenis_device, $merk_tipe, $keluhan, $nama_foto, $tanggal_masuk);

    if ($simpan) {
        header("Location: index.php?page=pelanggan_dashboard");
        exit;
    } else {
        $error = "Gagal mengajukan servis: " . mysqli_error($conn);
        include 'view/pelanggan_ajukan.php';
    }

} elseif ($page == 'pelanggan_detail_servis') {
    if (!isset($_GET['id'])) {
        header("Location: index.php?page=pelanggan_dashboard");
        exit;
    }

    $servis_id = $_GET['id'];
    $servis = getDetailServisPelanggan($conn, $servis_id, $pelanggan_id);

    if (!$servis) {
        header("Location: index.php?page=pelanggan_dashboard");
        exit;
    }

    $daftar_sparepart = getSparepartByServis($conn, $servis_id);
    include 'view/pelanggan_detail.php';
}
?>