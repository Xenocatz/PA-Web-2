 <?php
if ($page == 'login') {
    $error = "";
    $sukses = "";
    include 'view/login.php';

} elseif ($page == 'proses_login') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $user = cekLogin($conn, $username, $password);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: index.php?page=admin_dashboard");
            exit;
        } elseif ($user['role'] == 'mekanik') {
            header("Location: index.php?page=mekanik_dashboard");
            exit;
        } else {
            header("Location: index.php?page=pelanggan_dashboard");
            exit;
        }
    } else {
        $error = "Username atau password salah.";
        $sukses = "";
        include 'view/login.php';
    }

} elseif ($page == 'register') {
    $error = "";
    include 'view/register.php';

} elseif ($page == 'proses_register') {
    $nama     = $_POST['nama'];
    $no_hp    = $_POST['no_hp'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sudah_ada = cekUsername($conn, $username);

    if ($sudah_ada) {
        $error = "Username sudah terdaftar, silakan gunakan username lain.";
        include 'view/register.php';
    } else {
        $simpan = daftarPelanggan($conn, $nama, $username, $password, $no_hp);

        if ($simpan) {
            $sukses = "Pendaftaran berhasil, silakan login.";
            $error = "";
            include 'view/login.php';
        } else {
            $error = "Pendaftaran gagal: " . mysqli_error($conn);
            include 'view/register.php';
        }
    }

} elseif ($page == 'logout') {
    session_unset();
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}
?>