<?php
function cekLogin($conn, $username, $password) {
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    return $data;
}

function cekUsername($conn, $username) {
    $sql = "SELECT * FROM users WHERE username = '$username'";
    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {
        return true;
    } else {
        return false;
    }
}

function daftarPelanggan($conn, $nama, $username, $password, $no_hp) {
    $sql = "INSERT INTO users (nama, username, password, no_hp, role) 
            VALUES ('$nama', '$username', '$password', '$no_hp', 'pelanggan')";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function getAllMekanik($conn) {
    $sql = "SELECT * FROM users WHERE role = 'mekanik' ORDER BY id DESC";
    $query = mysqli_query($conn, $sql);
    return $query;
}

function getMekanikById($conn, $id) {
    $sql = "SELECT * FROM users WHERE id = '$id' AND role = 'mekanik'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_array($query);
    return $data;
}

function tambahMekanik($conn, $nama, $username, $password, $no_hp) {
    $sql = "INSERT INTO users (nama, username, password, no_hp, role) 
            VALUES ('$nama', '$username', '$password', '$no_hp', 'mekanik')";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function editMekanik($conn, $id, $nama, $username, $password, $no_hp) {
    $sql = "UPDATE users SET 
            nama = '$nama', 
            username = '$username', 
            password = '$password', 
            no_hp = '$no_hp' 
            WHERE id = '$id' AND role = 'mekanik'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}

function hapusMekanik($conn, $id) {
    $sql = "DELETE FROM users WHERE id = '$id' AND role = 'mekanik'";
    $hasil = mysqli_query($conn, $sql);
    return $hasil;
}
?>