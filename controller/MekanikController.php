<?php
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'mekanik') {
    header("Location: index.php?page=login");
    exit;
}

$mekanik_id = $_SESSION['user_id'];

if ($page == 'mekanik_dashboard') {
    $daftar_tugas = getServisByMekanik($conn, $mekanik_id);
    include 'view/mekanik_dashboard.php';

} elseif ($page == 'mekanik_kerjakan') {
    if (!isset($_GET['id'])) {
        header("Location: index.php?page=mekanik_dashboard");
        exit;
    }

    $servis_id = $_GET['id'];
    $servis = getDetailServisMekanik($conn, $servis_id, $mekanik_id);

    if (!$servis) {
        header("Location: index.php?page=mekanik_dashboard");
        exit;
    }

    $error = "";
    if (isset($_GET['error'])) {
        $error = $_GET['error'];
    }

    $pilihan_sparepart = getSparepartByJenis($conn, $servis['jenis_device']);
    $sparepart_terpakai = getSparepartByServis($conn, $servis_id);

    include 'view/mekanik_kerjakan.php';

} elseif ($page == 'mekanik_tambah_sparepart') {
    $servis_id    = $_POST['servis_id'];
    $sparepart_id = $_POST['sparepart_id'];
    $jumlah       = $_POST['jumlah'];

    $sparepart = getSparepartById($conn, $sparepart_id);

    if (!$sparepart) {
        header("Location: index.php?page=mekanik_kerjakan&id=" . $servis_id);
        exit;
    }

    if ($jumlah <= 0) {
        header("Location: index.php?page=mekanik_kerjakan&id=" . $servis_id . "&error=Jumlah minimal 1");
        exit;
    }

    if ($sparepart['stok'] < $jumlah) {
        header("Location: index.php?page=mekanik_kerjakan&id=" . $servis_id . "&error=Stok sparepart tidak mencukupi");
        exit;
    }

    $subtotal = $sparepart['harga'] * $jumlah;

    tambahDetailSparepart($conn, $servis_id, $sparepart_id, $jumlah, $subtotal);
    kurangiStokSparepart($conn, $sparepart_id, $jumlah);
    hitungUlangTotalBiaya($conn, $servis_id);

    header("Location: index.php?page=mekanik_kerjakan&id=" . $servis_id);
    exit;

} elseif ($page == 'mekanik_hapus_sparepart') {
    $detail_id = $_GET['detail_id'];
    $servis_id = $_GET['servis_id'];

    $detail = getDetailSparepartById($conn, $detail_id);

    if ($detail) {
        tambahStokSparepart($conn, $detail['sparepart_id'], $detail['jumlah']);
        hapusDetailSparepart($conn, $detail_id);
        hitungUlangTotalBiaya($conn, $servis_id);
    }

    header("Location: index.php?page=mekanik_kerjakan&id=" . $servis_id);
    exit;

} elseif ($page == 'mekanik_simpan_servis') {
    $servis_id  = $_POST['servis_id'];
    $biaya_jasa = $_POST['biaya_jasa'];
    $status     = $_POST['status'];

    updatePengerjaanServis($conn, $servis_id, $biaya_jasa, $status);
    hitungUlangTotalBiaya($conn, $servis_id);

    header("Location: index.php?page=mekanik_dashboard");
    exit;
}
?>