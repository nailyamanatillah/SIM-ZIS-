<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireLogin();

$db   = new Database();
$conn = $db->getKoneksi();
$zis  = new PencatatanZIS($conn);
$kas  = new PengeluaranKas($conn);
$zkt  = new PenyerahanZakat($conn);

$role   = Auth::getRole();
$userId = Auth::getUserId();

$pemasukanKas     = $zis->getSaldoKas();
$pengeluaranKas   = $kas->getTotalPengeluaran();
$saldoKasBersih   = $pemasukanKas - $pengeluaranKas;
$titipanMasuk     = $zis->getTitipanUang();
$penyerahanKeluar = $zkt->getTotalPenyerahanUang();
$titipanBersih    = $titipanMasuk - $penyerahanKeluar;
$fitrahMasuk      = $zis->getTotalPerJenis('Zakat Fitrah', Format::SATUAN_BERAS);
$fitrahKeluar     = $zkt->getTotalPenyerahanBeras();
$fitrahBersih     = $fitrahMasuk - $fitrahKeluar;

$errorMsg = '';
if (isset($_GET['error'])) {
    $msgs = [
        'akses_ditolak' => 'Anda tidak memiliki hak akses untuk halaman tersebut.',
        'data_verified' => 'Data yang sudah diverifikasi tidak dapat diubah.',
    ];
    $errorMsg = $msgs[$_GET['error']] ?? '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Sistem ZIS Masjid Agung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

    <?php include 'navbar.php'; ?>

    <div class="max-w-7xl mx-auto p-6 md:p-8">

        <?php if ($errorMsg): ?>
        <div class="mb-6 flex items-center bg-rose-50 border border-rose-200 text-rose-700 px-5 py-4 rounded-2xl text-sm font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <?= htmlspecialchars($errorMsg) ?>
        </div>
        <?php endif; ?>

        <header class="mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-emerald-900 tracking-tight">
                    <?php if ($role === Auth::ROLE_AMIL): ?>
                        Selamat Datang, <?= htmlspecialchars(Auth::getNama()) ?>
                    <?php else: ?>
                        Dashboard Manajemen ZIS
                    <?php endif; ?>
                </h1>
                <p class="text-slate-500 mt-1 text-sm">
                    <?php if ($role === Auth::ROLE_AMIL): ?>
                        Anda hanya dapat melihat dan menambah data yang Anda input sendiri.
                    <?php elseif ($role === Auth::ROLE_BENDAHARA): ?>
                        Laporan Transparansi Keuangan Terpadu 
                    <?php else: ?>
                        Ringkasan Dana & Riwayat Transaksi ZIS Masjid Agung Al-Muawwanah Sanggau
                    <?php endif; ?>
                </p>
            </div>
        </header>

        <?php if ($role !== Auth::ROLE_AMIL): ?>
        <h2 class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 mb-4">Rincian Pemasukan Per Sumber Dana</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-10">
            <?php
            $jenisData = [
                ['label' => 'Infaq',          'value' => Format::rupiah($zis->getTotalPerJenis('Infaq')),             'color' => 'text-emerald-600'],
                ['label' => 'Sedekah',         'value' => Format::rupiah($zis->getTotalPerJenis('Sedekah')),           'color' => 'text-emerald-600'],
                ['label' => 'Zakat Mal',       'value' => Format::rupiah($zis->getTotalPerJenis('Zakat Mal')),         'color' => 'text-blue-600'],
                ['label' => 'Zakat Produktif', 'value' => Format::rupiah($zis->getTotalPerJenis('Zakat Produktif')),   'color' => 'text-blue-600'],
                ['label' => 'Fidyah',          'value' => Format::rupiah($zis->getTotalPerJenis('Fidyah')),            'color' => 'text-blue-600'],
                ['label' => 'Fitrah (Rp)',     'value' => Format::rupiah($zis->getTotalPerJenis('Zakat Fitrah', Format::SATUAN_UANG)), 'color' => 'text-blue-600'],
                ['label' => 'Fitrah (Kg)',     'value' => $zis->getTotalPerJenis('Zakat Fitrah', Format::SATUAN_BERAS) . ' Kg', 'color' => 'text-rose-500'],
            ];
            foreach ($jenisData as $item):
            ?>
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase"><?= $item['label'] ?></p>
                <p class="font-bold <?= $item['color'] ?> text-sm mt-1"><?= $item['value'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <h2 class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 mb-4">Ringkasan Saldo Bersih</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm border-l-8 border-l-emerald-500">
                <h3 class="text-slate-400 text-xs font-bold uppercase tracking-wider">Saldo Kas Bersih</h3>
                <p class="text-3xl font-extrabold <?= $saldoKasBersih >= 0 ? 'text-slate-700' : 'text-rose-600' ?> mt-1">
                    <?= Format::rupiah($saldoKasBersih) ?>
                </p>
                <div class="mt-3 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-[11px]">
                    <div>
                        <p class="text-slate-400">Masuk (Infaq+Sedekah)</p>
                        <p class="font-bold text-emerald-600"><?= Format::rupiah($pemasukanKas) ?></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Keluar (Pengeluaran)</p>
                        <p class="font-bold text-rose-500"><?= Format::rupiah($pengeluaranKas) ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm border-l-8 border-l-blue-500">
                <h3 class="text-slate-400 text-xs font-bold uppercase tracking-wider">Sisa Titipan Zakat & Fidyah (Uang)</h3>
                <p class="text-3xl font-extrabold <?= $titipanBersih >= 0 ? 'text-slate-700' : 'text-rose-600' ?> mt-1">
                    <?= Format::rupiah($titipanBersih) ?>
                </p>
                <div class="mt-3 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-[11px]">
                    <div>
                        <p class="text-slate-400">Titipan Masuk</p>
                        <p class="font-bold text-blue-600"><?= Format::rupiah($titipanMasuk) ?></p>
                    </div>
                    <div>
                        <p class="text-slate-400">Telah Diserahkan</p>
                        <p class="font-bold text-rose-500"><?= Format::rupiah($penyerahanKeluar) ?></p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm border-l-8 border-l-rose-500">
                <h3 class="text-slate-400 text-xs font-bold uppercase tracking-wider">Sisa Zakat Fitrah (Beras)</h3>
                <p class="text-3xl font-extrabold <?= $fitrahBersih >= 0 ? 'text-slate-700' : 'text-rose-600' ?> mt-1">
                    <?= number_format($fitrahBersih, 2) ?> Kg
                </p>
                <div class="mt-3 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-[11px]">
                    <div>
                        <p class="text-slate-400">Beras Masuk</p>
                        <p class="font-bold text-rose-600"><?= number_format($fitrahMasuk, 2) ?> Kg</p>
                    </div>
                    <div>
                        <p class="text-slate-400">Telah Diserahkan</p>
                        <p class="font-bold text-rose-500"><?= number_format($fitrahKeluar, 2) ?> Kg</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="flex justify-between items-end mb-6">
            <div>
                <h2 class="text-2xl font-bold text-emerald-900 tracking-tight">
                    <?= ($role === Auth::ROLE_AMIL) ? 'Data ZIS yang Saya Input' : 'Riwayat Pemasukan ZIS' ?>
                </h2>
                <p class="text-sm text-slate-400">
                    <?= ($role === Auth::ROLE_AMIL) ? 'Daftar transaksi yang telah Anda catat' : 'Daftar transaksi masuk berdasarkan tanggal terbaru' ?>
                </p>
            </div>

            <?php if ($role !== Auth::ROLE_KETUA): ?>
            <a href="add.php" class="bg-slate-700 text-white px-8 py-3 rounded-2xl text-sm font-bold hover:bg-emerald-700 transition-all shadow-lg shadow-slate-100">
                + Tambah Data
            </a>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden mb-16">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase">
                    <tr>
                        <th class="p-5 tracking-widest text-center">Tanggal</th>
                        <th class="p-5 tracking-widest">Nama Muzakki</th>
                        <?php if ($role !== Auth::ROLE_AMIL): ?>
                        <th class="p-5 tracking-widest">Diinput Oleh</th>
                        <?php endif; ?>
                        <th class="p-5 tracking-widest text-center">Kategori ZIS</th>
                        <th class="p-5 tracking-widest text-center">Status</th>
                        <th class="p-5 tracking-widest text-right">Nominal</th>
                        <th class="p-5 tracking-widest text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php
                    $result = $zis->tampilSemua($userId, $role);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)):
                            $isVerified = ($row['status'] ?? 'pending') === 'verified';
                    ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-5 text-sm text-slate-500 text-center"><?= $row['Tanggal'] ?></td>
                        <td class="p-5 font-bold text-slate-800 capitalize"><?= htmlspecialchars($row['Nama']) ?></td>
                        <?php if ($role !== Auth::ROLE_AMIL): ?>
                        <td class="p-5 text-xs text-slate-500"><?= htmlspecialchars($row['nama_amil'] ?? '-') ?></td>
                        <?php endif; ?>
                        <td class="p-5 text-center">
                            <span class="px-3 py-1 bg-slate-100 rounded-full text-[10px] font-extrabold text-slate-600 uppercase">
                                <?= $row['Jenis_ZIS'] ?>
                            </span>
                        </td>
                        <td class="p-5 text-center">
                            <?php if ($isVerified): ?>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold uppercase">Verified</span>
                            <?php else: ?>
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 border border-amber-200 rounded-full text-[10px] font-extrabold uppercase">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-5 text-right font-black text-slate-700">
                            <?= ($row['Satuan'] == Format::SATUAN_UANG) ? Format::rupiah($row['Nominal']) : number_format($row['Nominal'], 2) . " Kg" ?>
                        </td>
                        <td class="p-5 text-center text-xs">
                            <div class="flex justify-center space-x-4">
                                <a href="detail.php?id=<?= $row['id'] ?>" class="text-emerald-500 hover:text-emerald-700 font-bold">Detail</a>
                                <?php if (Auth::canEdit() && !$isVerified): ?>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="text-blue-500 hover:text-blue-700 font-bold">Edit</a>
                                <?php endif; ?>
                                <?php if (Auth::canVerify() && !$isVerified): ?>
                                <a href="process.php?aksi=verifikasi&id=<?= $row['id'] ?>"
                                   onclick="return confirm('Verifikasi transaksi ini sebagai Bendahara?')"
                                   class="text-purple-500 hover:text-purple-700 font-bold">Verifikasi</a>
                                <?php endif; ?>
                                <?php if (Auth::canDelete()): ?>
                                <a href="delete.php?id=<?= $row['id'] ?>"
                                   onclick="return confirm('Hapus data ini?')"
                                   class="text-rose-400 hover:text-rose-600 font-bold">Hapus</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    } else {
                        $colspan = ($role !== Auth::ROLE_AMIL) ? 7 : 6;
                        echo "<tr><td colspan='$colspan' class='p-10 text-center text-slate-400 italic'>Belum ada data transaksi yang tercatat.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <footer class="mt-10 text-center">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">&copy; Sistem Informasi Manajemen ZIS Masjid Agung Al-Muawwanah Sanggau</p>
        </footer>
    </div>

</body>
</html>