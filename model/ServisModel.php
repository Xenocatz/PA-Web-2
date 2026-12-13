<?php
function tambahServis($conn, $pelanggan_id, $jenis_device, $merk_tipe, $keluhan, $foto_device, $tanggal_masuk) {
    $sql = "INSERT INTO servis (pelanggan_id, jenis_device, merk_tipe, keluhan, foto_device, tanggal_masuk, status) 
            VALUES ('$pelanggan_id', '$jenis_device', '$merk_tipe', '$keluhan', '$foto_device', '$tanggal_masuk', 'menunggu')";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function getServisByPelanggan($conn, $pelanggan_id) {
    $sql = "SELECT servis.*, users.nama AS nama_mekanik 
            FROM servis 
            LEFT JOIN users ON servis.mekanik_id = users.id 
            WHERE servis.pelanggan_id = '$pelanggan_id' 
            ORDER BY servis.id DESC";
    $query = mysqli_query($conn, $sql);
    return $query;
}

function getDetailServisPelanggan($conn, $servis_id, $pelanggan_id) {
    $sql = "SELECT servis.*, users.nama AS nama_mekanik 
            FROM servis 
            LEFT JOIN users ON servis.mekanik_id = users.id 
            WHERE servis.id = '$servis_id' AND servis.pelanggan_id = '$pelanggan_id'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    return $data;
}

function getSparepartByServis($conn, $servis_id) {
    $sql = "SELECT detail_sparepart.*, sparepart.nama_sparepart, sparepart.harga 
            FROM detail_sparepart 
            JOIN sparepart ON detail_sparepart.sparepart_id = sparepart.id 
            WHERE detail_sparepart.servis_id = '$servis_id'";
    $query = mysqli_query($conn, $sql);
    return $query;
}
function getAllServis($conn) {
    $sql = "SELECT servis.*, pelanggan.nama AS nama_pelanggan, pelanggan.no_hp AS hp_pelanggan, mekanik.nama AS nama_mekanik 
            FROM servis 
            JOIN users AS pelanggan ON servis.pelanggan_id = pelanggan.id 
            LEFT JOIN users AS mekanik ON servis.mekanik_id = mekanik.id 
            ORDER BY servis.id DESC";
    $query = mysqli_query($conn, $sql);
    return $query;
}

function pilihMekanikServis($conn, $servis_id, $mekanik_id) {
    $sql = "UPDATE servis SET mekanik_id = '$mekanik_id', status = 'diproses' WHERE id = '$servis_id'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function ubahStatusServis($conn, $servis_id, $status) {
    $sql = "UPDATE servis SET status = '$status' WHERE id = '$servis_id'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}
function getServisByMekanik($conn, $mekanik_id) {
    $sql = "SELECT servis.*, users.nama AS nama_pelanggan, users.no_hp AS hp_pelanggan 
            FROM servis 
            JOIN users ON servis.pelanggan_id = users.id 
            WHERE servis.mekanik_id = '$mekanik_id' 
            ORDER BY servis.id DESC";
    $query = mysqli_query($conn, $sql);
    return $query;
}

function getDetailServisMekanik($conn, $servis_id, $mekanik_id) {
    $sql = "SELECT servis.*, users.nama AS nama_pelanggan, users.no_hp AS hp_pelanggan 
            FROM servis 
            JOIN users ON servis.pelanggan_id = users.id 
            WHERE servis.id = '$servis_id' AND servis.mekanik_id = '$mekanik_id'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    return $data;
}

function tambahDetailSparepart($conn, $servis_id, $sparepart_id, $jumlah, $subtotal) {
    $sql = "INSERT INTO detail_sparepart (servis_id, sparepart_id, jumlah, subtotal) 
            VALUES ('$servis_id', '$sparepart_id', '$jumlah', '$subtotal')";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function getDetailSparepartById($conn, $detail_id) {
    $sql = "SELECT * FROM detail_sparepart WHERE id = '$detail_id'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    return $data;
}

function hapusDetailSparepart($conn, $detail_id) {
    $sql = "DELETE FROM detail_sparepart WHERE id = '$detail_id'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function hitungUlangTotalBiaya($conn, $servis_id) {
    $sql_sp = "SELECT SUM(subtotal) AS total_sp FROM detail_sparepart WHERE servis_id = '$servis_id'";
    $query_sp = mysqli_query($conn, $sql_sp);
    $data_sp = mysqli_fetch_array($query_sp);

    $total_sparepart = 0;
    if ($data_sp['total_sp'] != null) {
        $total_sparepart = $data_sp['total_sp'];
    }

    $sql_servis = "SELECT biaya_jasa FROM servis WHERE id = '$servis_id'";
    $query_servis = mysqli_query($conn, $sql_servis);
    $data_servis = mysqli_fetch_array($query_servis);

    $biaya_jasa = $data_servis['biaya_jasa'];
    $total_biaya = $total_sparepart + $biaya_jasa;

    $sql_update = "UPDATE servis SET total_biaya = '$total_biaya' WHERE id = '$servis_id'";
    $hasil = mysqli_query($conn, $sql_update);
    return $hasil;
}

function updatePengerjaanServis($conn, $servis_id, $biaya_jasa, $status) {
    $sql = "UPDATE servis SET biaya_jasa = '$biaya_jasa', status = '$status' WHERE id = '$servis_id'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}
?>