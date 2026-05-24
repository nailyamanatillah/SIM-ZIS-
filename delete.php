<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireLogin();

if (!Auth::canDelete()) {
    header("Location: index.php?error=akses_ditolak");
    exit;
}

$db   = new Database();
$conn = $db->getKoneksi();
$zis  = new PencatatanZIS($conn);

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header("Location: index.php");
    exit;
}

if ($zis->hapus($id)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>