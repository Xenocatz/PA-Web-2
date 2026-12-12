<?php
include 'model/servis_model.php';
global $conn;

$pesan = "";

if (isset($_POST['ajukan_servis'])) {
    $nama            = $_POST['nama'];
    $no_hp           = $_POST['no_hp'];
    $jenis_perangkat = $_POST['jenis_perangkat'];
    $merk_tipe       = $_POST['merk_tipe'];
    $keluhan         = $_POST['keluhan'];

    $hasil = tambahServisPelanggan($conn, $nama, $no_hp, $jenis_perangkat, $merk_tipe, $keluhan);

    if ($hasil) {
        $pesan = "Pengajuan servis berhasil dikirim. Silakan pantau statusnya di tabel bawah.";
    } else {
        $pesan = "Gagal mengirim pengajuan servis.";
    }
}

$cari = "";
if (isset($_GET['cari'])) {
    $cari = trim($_GET['cari']);
}

$daftar_servis = ambilSemuaServis($conn, "", $cari);

$detail_servis = null;
$rincian_sparepart = null;
if (isset($_GET['detail_id'])) {
    $detail_id = $_GET['detail_id'];
    $detail_servis = ambilServisById($conn, $detail_id);
    $rincian_sparepart = ambilDetailSparepartServis($conn, $detail_id);
}

include 'view/pelanggan.php';
