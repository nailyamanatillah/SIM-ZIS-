<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireRole([Auth::ROLE_BENDAHARA]);

$db   = new Database();
$conn = $db->getKoneksi();
$kas  = new PengeluaranKas($conn);
$zkt  = new PenyerahanZakat($conn);

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

switch ($aksi) {
    case 'tambah_kas':
        $kas->simpan(
            $_POST['Tanggal'],
            $_POST['Keterangan'],
            $_POST['Nominal'],
            $_POST['Kategori'] ?? '',
            Auth::getUserId()
        );
        header("Location: pengeluaran.php?tab=kas");
        break;
    case 'edit_kas':
        $kas->perbarui(
            (int)$_POST['id'],
            $_POST['Tanggal'],
            $_POST['Keterangan'],
            $_POST['Nominal'],
            $_POST['Kategori'] ?? ''
        );
        header("Location: pengeluaran.php?tab=kas");
        break;
    case 'hapus_kas':
        $kas->hapus((int)($_GET['id'] ?? 0));
        header("Location: pengeluaran.php?tab=kas");
        break;
    case 'verifikasi_kas':
        $kas->verifikasi((int)($_GET['id'] ?? 0), Auth::getUserId());
        header("Location: pengeluaran.php?tab=kas");
        break;
    case 'tambah_zakat':
        $zkt->simpan(
            $_POST['Tanggal'],
            $_POST['Jenis_Zakat'],
            $_POST['Penerima'],
            $_POST['Keterangan'] ?? '',
            $_POST['Nominal'],
            $_POST['Satuan'] ?? 'Rupiah',
            Auth::getUserId()
        );
        header("Location: pengeluaran.php?tab=zakat");
        break;
    case 'edit_zakat':
        $zkt->perbarui(
            (int)$_POST['id'],
            $_POST['Tanggal'],
            $_POST['Jenis_Zakat'],
            $_POST['Penerima'],
            $_POST['Keterangan'] ?? '',
            $_POST['Nominal'],
            $_POST['Satuan'] ?? 'Rupiah'
        );
        header("Location: pengeluaran.php?tab=zakat");
        break;
    case 'hapus_zakat':
        $zkt->hapus((int)($_GET['id'] ?? 0));
        header("Location: pengeluaran.php?tab=zakat");
        break;
    case 'verifikasi_zakat':
        $zkt->verifikasi((int)($_GET['id'] ?? 0), Auth::getUserId());
        header("Location: pengeluaran.php?tab=zakat");
        break;

    default:
        header("Location: pengeluaran.php");
}
exit;