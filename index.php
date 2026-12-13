<?php
session_start();

include 'config/koneksi.php';
include 'model/UserModel.php';
include 'model/ServisModel.php';
include 'model/SparepartModel.php';

$page = 'login';
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}

if ($page == 'login' || $page == 'proses_login' || $page == 'register' || $page == 'proses_register' || $page == 'logout') {
    include 'controller/AuthController.php';

} elseif ($page == 'pelanggan_dashboard' || $page == 'ajukan_servis' || $page == 'proses_ajukan_servis' || $page == 'pelanggan_detail_servis') {
    include 'controller/PelangganController.php';

} elseif ($page == 'admin_dashboard' || $page == 'admin_pilih_mekanik' || $page == 'admin_ubah_status' || $page == 'admin_mekanik' || $page == 'admin_tambah_mekanik' || $page == 'admin_edit_mekanik' || $page == 'admin_hapus_mekanik' || $page == 'admin_sparepart' || $page == 'admin_tambah_sparepart' || $page == 'admin_edit_sparepart' || $page == 'admin_hapus_sparepart') {
    include 'controller/AdminController.php';

} elseif ($page == 'mekanik_dashboard' || $page == 'mekanik_kerjakan' || $page == 'mekanik_tambah_sparepart' || $page == 'mekanik_hapus_sparepart' || $page == 'mekanik_simpan_servis') {
    include 'controller/MekanikController.php';

} else {
    header("Location: index.php?page=login");
    exit;
}
?>