<?php
include 'config/koneksi.php';

$page = "home";
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}

if ($page == "pelanggan") {
    include 'controller/pelanggan_controller.php';
} elseif ($page == "mekanik" || $page == "mekanik_detail") {
    include 'controller/mekanik_controller.php';
} elseif ($page == "sparepart") {
    include 'controller/sparepart_controller.php';
} else {
    include 'view/home.php';
}
