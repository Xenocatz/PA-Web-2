<?php
function ambilSemuaSparepart($conn)
{
    return mysqli_query($conn, "SELECT * FROM sparepart ORDER BY kategori ASC, nama_sparepart ASC");
}

function ambilSparepartByKategori($conn, $kategori)
{
    return mysqli_query($conn, "SELECT * FROM sparepart WHERE kategori = '$kategori' ORDER BY nama_sparepart ASC");
}

function tambahSparepartBaru($conn, $nama_sparepart, $kategori, $harga, $stok)
{
    $sql = "INSERT INTO sparepart (nama_sparepart, kategori, harga, stok) 
            VALUES ('$nama_sparepart', '$kategori', '$harga', '$stok')";
    return mysqli_query($conn, $sql);
}

function tambahStokSparepart($conn, $id, $tambah_stok)
{
    $sql = "UPDATE sparepart SET stok = stok + $tambah_stok WHERE id = '$id'";
    return mysqli_query($conn, $sql);
}

function hapusSparepart($conn, $id)
{
    $sql = "DELETE FROM sparepart WHERE id = '$id'";
    return mysqli_query($conn, $sql);
}
