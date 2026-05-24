<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireLogin();

$db   = new Database();
$conn = $db->getKoneksi();
$zis  = new PencatatanZIS($conn);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; 
} else {
    header("Location: index.php");
    exit;
}

$data = $zis->cariById($id);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

if (Auth::isAmil() && $data['created_by'] != Auth::getUserId()) {
    header("Location: index.php?error=akses_ditolak");
    exit;
}

$isVerified = ($data['status'] ?? 'pending') === 'verified';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail — <?= htmlspecialchars($data['Nama']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

    <?php include 'navbar.php'; ?>

    <div class="max-w-4xl mx-auto p-6 md:p-8">
        <div class="flex justify-between items-center mb-8">
            <a href="index.php" class="flex items-center text-emerald-700 font-bold hover:text-emerald-900 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Dashboard
            </a>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">ID Transaksi: <?= $data['id'] ?></span>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="bg-emerald-900 p-10 text-white">
                <div class="flex justify-between items-start flex-wrap gap-4">
                    <div>
                        <p class="text-emerald-300 text-xs font-bold uppercase tracking-[0.2em] mb-2">Informasi Pembayar ZIS</p>
                        <h1 class="text-4xl font-extrabold tracking-tight"><?= htmlspecialchars($data['Nama']) ?></h1>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <div class="bg-emerald-800/50 px-6 py-3 rounded-2xl border border-emerald-700/50 text-center">
                            <p class="text-emerald-300 text-[10px] font-bold uppercase">Kategori</p>
                            <p class="text-lg font-black uppercase"><?= $data['Jenis_ZIS'] ?></p>
                        </div>
                        <?php if ($isVerified): ?>
                        <span class="px-4 py-1.5 bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 rounded-full text-[10px] font-extrabold uppercase tracking-widest">
                            ✓ Telah Diverifikasi
                        </span>
                        <?php else: ?>
                        <span class="px-4 py-1.5 bg-amber-500/20 border border-amber-400/30 text-amber-300 rounded-full text-[10px] font-extrabold uppercase tracking-widest">
                            ⏳ Menunggu Verifikasi
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="p-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div class="space-y-8">
                        <div>
                            <h3 class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-3">Alamat & Kontak Muzakki/Donatur</h3>
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <span class="w-24 text-sm font-semibold text-slate-500">Alamat</span>
                                    <span class="flex-1 text-sm text-slate-800 italic">
                                        <?= !empty($data['Alamat']) ? htmlspecialchars($data['Alamat']) : 'Tidak mencantumkan alamat' ?>
                                    </span>
                                </div>
                                <div class="flex items-center">
                                    <span class="w-24 text-sm font-semibold text-slate-500">Kontak</span>
                                    <span class="flex-1 text-sm text-slate-800">
                                        <?= !empty($data['Kontak']) ? htmlspecialchars($data['Kontak']) : '-' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-3">Waktu Transaksi</h3>
                            <p class="text-slate-800 font-bold"><?= date('l, d F Y', strtotime($data['Tanggal'])) ?></p>
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-[2rem] p-8 border border-slate-100 flex flex-col justify-center items-center text-center">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest mb-2">Total Penyerahan</p>
                        <h2 class="text-4xl font-black text-emerald-900 mb-2">
                            <?php
                            if ($data['Satuan'] == Format::SATUAN_UANG) {
                                echo Format::rupiah($data['Nominal']);
                            } else {
                                echo number_format($data['Nominal'], 2) . " <span class='text-xl font-bold'>Kg</span>";
                            }
                            ?>
                        </h2>
                        <div class="px-4 py-1 bg-white border border-slate-200 rounded-full shadow-sm">
                            <p class="text-[10px] font-bold text-slate-500 uppercase">Satuan: <?= $data['Satuan'] ?></p>
                        </div>
                    </div>
                </div>

                <hr class="my-10 border-slate-100">

                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-xs text-slate-400 italic">Data ini merupakan bagian dari laporan transparansi keuangan terpadu.</p>
                    <div class="flex space-x-3">
                        <?php if (Auth::canEdit() && !$isVerified): ?>
                        <a href="edit.php?id=<?= $data['id'] ?>" class="bg-blue-600 text-white px-8 py-2.5 rounded-xl text-xs font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                            Edit Data
                        </a>
                        <?php endif; ?>
                        <?php if (Auth::canVerify() && !$isVerified): ?>
                        <a href="process.php?aksi=verifikasi&id=<?= $data['id'] ?>"
                           onclick="return confirm('Verifikasi dan sahkan transaksi ini?')"
                           class="bg-purple-600 text-white px-8 py-2.5 rounded-xl text-xs font-bold hover:bg-purple-700 transition-all">
                            Verifikasi
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>