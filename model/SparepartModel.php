<?php
function getAllSparepart($conn) {
    $sql = "SELECT * FROM sparepart ORDER BY jenis_device ASC, nama_sparepart ASC";
    $query = mysqli_query($conn, $sql);
    return $query;
}

function getSparepartById($conn, $id) {
    $sql = "SELECT * FROM sparepart WHERE id = '$id'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    return $data;
}

function tambahSparepart($conn, $nama_sparepart, $jenis_device, $stok, $harga) {
    $sql = "INSERT INTO sparepart (nama_sparepart, jenis_device, stok, harga) 
            VALUES ('$nama_sparepart', '$jenis_device', '$stok', '$harga')";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function editSparepart($conn, $id, $nama_sparepart, $jenis_device, $stok, $harga) {
    $sql = "UPDATE sparepart SET 
            nama_sparepart = '$nama_sparepart', 
            jenis_device = '$jenis_device', 
            stok = '$stok', 
            harga = '$harga' 
            WHERE id = '$id'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function hapusSparepart($conn, $id) {
    $sql = "DELETE FROM sparepart WHERE id = '$id'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}
function getSparepartByJenis($conn, $jenis_device) {$sql = "SELECT * FROM sparepart 
            WHERE jenis_device = '$jenis_device' AND stok > 0 
            ORDER BY nama_sparepart ASC";
    $query = mysqli_query($conn,$sql);
    return $query;
}

function kurangiStokSparepart($conn,$id, $jumlah) {$sql = "UPDATE sparepart SET stok = stok - $jumlah WHERE id = '$id'";
    $hasil = mysqli_query($conn,$sql);
    return $hasil;
}

function tambahStokSparepart($conn,$id, $jumlah) {$sql = "UPDATE sparepart SET stok = stok + $jumlah WHERE id = '$id'";
    $hasil = mysqli_query($conn,$sql);
    return $hasil;
}
?>