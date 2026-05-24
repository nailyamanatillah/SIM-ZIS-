<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireLogin();

$db   = new Database();
$conn = $db->getKoneksi();
$zis  = new PencatatanZIS($conn);
$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

if ($aksi === 'tambah') {
    if (!in_array(Auth::getRole(), [Auth::ROLE_AMIL, Auth::ROLE_BENDAHARA])) {
        header("Location: index.php?error=akses_ditolak"); exit;
    }
    $zis->setNama($_POST['Nama']);
    $zis->setTanggal($_POST['Tanggal']);
    $zis->setJenisZIS($_POST['Jenis_ZIS']);
    $zis->setKontak($_POST['Kontak'] ?? '');
    $zis->setAlamat($_POST['Alamat'] ?? '');
    $zis->setNominal($_POST['Nominal']);
    $zis->setSatuan($_POST['Satuan']);
    $zis->simpan(Auth::getUserId());
    header("Location: index.php");

} elseif ($aksi === 'edit') {
    if (!Auth::canEdit()) {
        header("Location: index.php?error=akses_ditolak"); exit;
    }
    $zis->setId($_POST['id']);
    $zis->setNama($_POST['Nama']);
    $zis->setTanggal($_POST['Tanggal']);
    $zis->setJenisZIS($_POST['Jenis_ZIS']);
    $zis->setKontak($_POST['Kontak'] ?? '');
    $zis->setAlamat($_POST['Alamat'] ?? '');
    $zis->setNominal($_POST['Nominal']);
    $zis->setSatuan($_POST['Satuan']);
    $result = $zis->perbarui();
    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }

} elseif ($aksi === 'verifikasi') {
    if (!Auth::canVerify()) {
        header("Location: index.php?error=akses_ditolak"); exit;
    }
    $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
    if ($id) {
        $zis->verifikasi($id, Auth::getUserId());
    }
    header("Location: index.php");

} else {
    header("Location: index.php");
}