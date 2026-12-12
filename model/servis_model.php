<?php
function ambilSemuaServis($conn, $status_filter, $cari)
{
    $sql = "SELECT servis.*, pelanggan.nama, pelanggan.no_hp FROM servis JOIN pelanggan ON servis.pelanggan_id = pelanggan.id WHERE 1=1";

    if ($status_filter != "") {
        $sql = $sql . " AND servis.status = '$status_filter'";
    }

    if ($cari != "") {
        $sql = $sql . " AND (pelanggan.nama LIKE '%$cari%' OR pelanggan.no_hp LIKE '%$cari%' OR servis.merk_tipe LIKE '%$cari%')";
    }

    $sql = $sql . " ORDER BY servis.id DESC";
    return mysqli_query($conn, $sql);
}

function ambilServisById($conn, $id)
{
    $sql = "SELECT servis.*, pelanggan.nama, pelanggan.no_hp FROM servis JOIN pelanggan ON servis.pelanggan_id = pelanggan.id WHERE servis.id = '$id'";
    $hasil = mysqli_query($conn, $sql);
    return mysqli_fetch_array($hasil);
}

function ambilDetailSparepartServis($conn, $servis_id)
{
    $sql = "SELECT detail_servis.*, sparepart.nama_sparepart, sparepart.harga FROM detail_servis JOIN sparepart ON detail_servis.sparepart_id = sparepart.id WHERE detail_servis.servis_id = '$servis_id'";
    return mysqli_query($conn, $sql);
}

function tambahServisPelanggan($conn, $nama, $no_hp, $jenis_perangkat, $merk_tipe, $keluhan)
{
    $cek = mysqli_query($conn, "SELECT id FROM pelanggan WHERE no_hp = '$no_hp'");

    if (mysqli_num_rows($cek) > 0) {
        $data_pelanggan = mysqli_fetch_array($cek);
        $pelanggan_id = $data_pelanggan['id'];
    } else {
        mysqli_query($conn, "INSERT INTO pelanggan (nama, no_hp) VALUES ('$nama', '$no_hp')");
        $pelanggan_id = mysqli_insert_id($conn);
    }

    $tanggal_masuk = date('Y-m-d');
    $sql = "INSERT INTO servis (pelanggan_id, jenis_perangkat, merk_tipe, keluhan, tanggal_masuk, biaya_jasa, total_biaya, status) 
            VALUES ('$pelanggan_id', '$jenis_perangkat', '$merk_tipe', '$keluhan', '$tanggal_masuk', 0, 0, 'antre')";
    return mysqli_query($conn, $sql);
}

function hitungUlangTotalBiaya($conn, $servis_id)
{
    $q_servis = mysqli_query($conn, "SELECT biaya_jasa FROM servis WHERE id = '$servis_id'");
    $d_servis = mysqli_fetch_array($q_servis);
    $biaya_jasa = $d_servis['biaya_jasa'];

    $q_detail = mysqli_query($conn, "SELECT SUM(subtotal) AS total_part FROM detail_servis WHERE servis_id = '$servis_id'");
    $d_detail = mysqli_fetch_array($q_detail);

    $total_part = 0;
    if ($d_detail['total_part'] != null) {
        $total_part = $d_detail['total_part'];
    }

    $total_biaya = $biaya_jasa + $total_part;
    mysqli_query($conn, "UPDATE servis SET total_biaya = '$total_biaya' WHERE id = '$servis_id'");
}

function updateStatusDanJasa($conn, $servis_id, $status, $biaya_jasa)
{
    $sql = "UPDATE servis SET status = '$status', biaya_jasa = '$biaya_jasa' WHERE id = '$servis_id'";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        hitungUlangTotalBiaya($conn, $servis_id);
    }
    return $hasil;
}

function tambahSparepartKeServis($conn, $servis_id, $sparepart_id, $jumlah)
{
    if ($jumlah <= 0) {
        return "Jumlah sparepart minimal 1.";
    }

    $q_part = mysqli_query($conn, "SELECT harga, stok FROM sparepart WHERE id = '$sparepart_id'");
    $d_part = mysqli_fetch_array($q_part);

    if (!$d_part) {
        return "Sparepart tidak ditemukan.";
    }

    if ($d_part['stok'] < $jumlah) {
        return "Stok sparepart tidak mencukupi. Sisa stok: " . $d_part['stok'];
    }

    $subtotal = $d_part['harga'] * $jumlah;

    $sql_insert = "INSERT INTO detail_servis (servis_id, sparepart_id, jumlah, subtotal) 
                   VALUES ('$servis_id', '$sparepart_id', '$jumlah', '$subtotal')";
    $berhasil = mysqli_query($conn, $sql_insert);

    if ($berhasil) {
        mysqli_query($conn, "UPDATE sparepart SET stok = stok - $jumlah WHERE id = '$sparepart_id'");
        hitungUlangTotalBiaya($conn, $servis_id);
        return "";
    } else {
        return "Gagal menambahkan sparepart.";
    }
}

function hapusSparepartDariServis($conn, $detail_id, $servis_id)
{
    $q_detail = mysqli_query($conn, "SELECT sparepart_id, jumlah FROM detail_servis WHERE id = '$detail_id'");
    $d_detail = mysqli_fetch_array($q_detail);

    if ($d_detail) {
        $sparepart_id = $d_detail['sparepart_id'];
        $jumlah = $d_detail['jumlah'];

        mysqli_query($conn, "DELETE FROM detail_servis WHERE id = '$detail_id'");
        mysqli_query($conn, "UPDATE sparepart SET stok = stok + $jumlah WHERE id = '$sparepart_id'");
        hitungUlangTotalBiaya($conn, $servis_id);
    }
}

function hapusServis($conn, $servis_id)
{
    $q_detail = mysqli_query($conn, "SELECT sparepart_id, jumlah FROM detail_servis WHERE servis_id = '$servis_id'");

    while ($row = mysqli_fetch_array($q_detail)) {
        $sparepart_id = $row['sparepart_id'];
        $jumlah = $row['jumlah'];
        mysqli_query($conn, "UPDATE sparepart SET stok = stok + $jumlah WHERE id = '$sparepart_id'");
    }

    mysqli_query($conn, "DELETE FROM servis WHERE id = '$servis_id'");
}
