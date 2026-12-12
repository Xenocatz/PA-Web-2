<?php
include 'model/servis_model.php';
include 'model/sparepart_model.php';
global $conn, $page;

$pesan_error = "";
$pesan_sukses = "";

if ($page == "mekanik") {
    if (isset($_GET['hapus_id'])) {
        hapusServis($conn, $_GET['hapus_id']);
        header("Location: index.php?page=mekanik");
        exit;
    }

    $status_filter = "";
    if (isset($_GET['status'])) {
        $status_filter = $_GET['status'];
    }

    $cari = "";
    if (isset($_GET['cari'])) {
        $cari = trim($_GET['cari']);
    }

    $daftar_servis = ambilSemuaServis($conn, $status_filter, $cari);
    include 'view/mekanik.php';
} elseif ($page == "mekanik_detail") {
    if (!isset($_GET['id'])) {
        header("Location: index.php?page=mekanik");
        exit;
    }

    $servis_id = $_GET['id'];

    if (isset($_POST['update_servis'])) {
        $status     = $_POST['status'];
        $biaya_jasa = $_POST['biaya_jasa'];

        updateStatusDanJasa($conn, $servis_id, $status, $biaya_jasa);
        $pesan_sukses = "Status dan biaya jasa berhasil diperbarui.";
    }

    if (isset($_POST['tambah_sparepart'])) {
        $sparepart_id = $_POST['sparepart_id'];
        $jumlah       = $_POST['jumlah'];

        $error = tambahSparepartKeServis($conn, $servis_id, $sparepart_id, $jumlah);
        if ($error != "") {
            $pesan_error = $error;
        } else {
            $pesan_sukses = "Sparepart berhasil ditambahkan dan stok otomatis berkurang.";
        }
    }

    if (isset($_GET['hapus_part'])) {
        hapusSparepartDariServis($conn, $_GET['hapus_part'], $servis_id);
        header("Location: index.php?page=mekanik_detail&id=" . $servis_id);
        exit;
    }

    $servis = ambilServisById($conn, $servis_id);
    if (!$servis) {
        echo "Data servis tidak ditemukan.";
        exit;
    }

    $daftar_sparepart_tersedia = ambilSparepartByKategori($conn, $servis['jenis_perangkat']);
    $rincian_sparepart = ambilDetailSparepartServis($conn, $servis_id);

    include 'view/mekanik_detail.php';
}
