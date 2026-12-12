<?php
include 'model/sparepart_model.php';
global $conn;

$pesan_error = "";
$pesan_sukses = "";

if (isset($_POST['simpan_sparepart'])) {
    $nama_sparepart = $_POST['nama_sparepart'];
    $kategori       = $_POST['kategori'];
    $harga          = $_POST['harga'];
    $stok           = $_POST['stok'];

    $hasil = tambahSparepartBaru($conn, $nama_sparepart, $kategori, $harga, $stok);
    if ($hasil) {
        $pesan_sukses = "Sparepart baru berhasil ditambahkan.";
    } else {
        $pesan_error = "Gagal menambahkan sparepart.";
    }
}

if (isset($_POST['tambah_stok'])) {
    $id          = $_POST['id'];
    $tambah_stok = $_POST['jumlah_tambah'];

    if ($tambah_stok > 0) {
        tambahStokSparepart($conn, $id, $tambah_stok);
        $pesan_sukses = "Stok sparepart berhasil diperbarui.";
    }
}

if (isset($_GET['hapus'])) {
    $hasil = hapusSparepart($conn, $_GET['hapus']);
    if ($hasil) {
        header("Location: index.php?page=sparepart");
        exit;
    } else {
        $pesan_error = "Sparepart tidak bisa dihapus karena sudah pernah dipakai pada transaksi servis.";
    }
}

$daftar_sparepart = ambilSemuaSparepart($conn);
include 'view/sparepart.php';
