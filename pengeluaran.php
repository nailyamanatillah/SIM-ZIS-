<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireRole([Auth::ROLE_BENDAHARA, Auth::ROLE_KETUA]);

$db   = new Database();
$conn = $db->getKoneksi();
$kas  = new PengeluaranKas($conn);
$zkt  = new PenyerahanZakat($conn);
$zis  = new PencatatanZIS($conn);

$pemasukanKas     = $zis->getSaldoKas();
$pengeluaranKas   = $kas->getTotalPengeluaran();
$saldoKasBersih   = $pemasukanKas - $pengeluaranKas;
$titipanMasuk     = $zis->getTitipanUang();
$penyerahanKeluar = $zkt->getTotalPenyerahanUang();
$titipanBersih    = $titipanMasuk - $penyerahanKeluar;
$fitrahMasuk      = $zis->getTotalPerJenis('Zakat Fitrah', Format::SATUAN_BERAS);
$fitrahKeluar     = $zkt->getTotalPenyerahanBeras();
$fitrahBersih     = $fitrahMasuk - $fitrahKeluar;

$tab = $_GET['tab'] ?? 'kas';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran — SIM ZIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <?php include 'navbar.php'; ?>
    <div class="max-w-7xl mx-auto p-6 md:p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-emerald-900">Manajemen Pengeluaran</h1>
                <p class="text-slate-500 text-sm mt-1">Pencatatan pengeluaran kas masjid dan penyerahan titipan zakat</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Saldo Kas Tersisa</p>
                <p class="text-2xl font-extrabold <?= $saldoKasBersih >= 0 ? 'text-emerald-700' : 'text-rose-600' ?> mt-1">
                    <?= Format::rupiah($saldoKasBersih) ?>
                </p>
                <p class="text-[11px] text-slate-400 mt-1">Masuk <?= Format::rupiah($pemasukanKas) ?> · Keluar <?= Format::rupiah($pengeluaranKas) ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sisa Titipan Zakat & Fidyah</p>
                <p class="text-2xl font-extrabold <?= $titipanBersih >= 0 ? 'text-blue-700' : 'text-rose-600' ?> mt-1">
                    <?= Format::rupiah($titipanBersih) ?>
                </p>
                <p class="text-[11px] text-slate-400 mt-1">Masuk <?= Format::rupiah($titipanMasuk) ?> · Diserahkan <?= Format::rupiah($penyerahanKeluar) ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sisa Zakat Fitrah (Beras)</p>
                <p class="text-2xl font-extrabold <?= $fitrahBersih >= 0 ? 'text-rose-600' : 'text-rose-700' ?> mt-1">
                    <?= number_format($fitrahBersih, 2) ?> Kg
                </p>
                <p class="text-[11px] text-slate-400 mt-1">Masuk <?= number_format($fitrahMasuk, 2) ?> Kg · Diserahkan <?= number_format($fitrahKeluar, 2) ?> Kg</p>
            </div>
        </div>

        <div class="flex space-x-2 mb-6 bg-white border border-slate-100 rounded-2xl p-1.5 shadow-sm w-fit">
            <a href="?tab=kas"
               class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all
                      <?= $tab === 'kas' ? 'bg-emerald-700 text-white shadow' : 'text-slate-500 hover:text-emerald-700' ?>">
                Pengeluaran Saldo Kas
            </a>
            <a href="?tab=zakat"
               class="px-5 py-2.5 rounded-xl text-sm font-bold transition-all
                      <?= $tab === 'zakat' ? 'bg-blue-700 text-white shadow' : 'text-slate-500 hover:text-blue-700' ?>">
                Penyerahan Zakat & Fidyah
            </a>
        </div>

        <?php if ($tab === 'kas'): ?>
        <div class="flex justify-between items-center mb-5">
            <div>
                <h2 class="text-xl font-extrabold text-emerald-900">Pengeluaran Saldo Kas</h2>
                <p class="text-xs text-slate-400 mt-0.5">Dana dari Infaq & Sedekah yang digunakan untuk keperluan masjid</p>
            </div>
            <?php if (Auth::isBendahara()): ?>
            <a href="add_pengeluaran.php?jenis=kas"
               class="bg-emerald-700 text-white px-7 py-3 rounded-2xl text-sm font-bold hover:bg-emerald-800 transition-all shadow-lg shadow-emerald-100">
                + Tambah Pengeluaran Kas
            </a>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase">
                    <tr>
                        <th class="p-5 tracking-widest text-center">Tanggal</th>
                        <th class="p-5 tracking-widest">Keterangan</th>
                        <th class="p-5 tracking-widest text-center">Kategori</th>
                        <th class="p-5 tracking-widest text-center">Diinput Oleh</th>
                        <th class="p-5 tracking-widest text-center">Status</th>
                        <th class="p-5 tracking-widest text-right">Nominal</th>
                        <?php if (Auth::isBendahara()): ?>
                        <th class="p-5 tracking-widest text-center">Opsi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php
                    $rows = $kas->tampilSemua();
                    if (mysqli_num_rows($rows) > 0):
                        $totalKas = 0;
                        while ($row = mysqli_fetch_assoc($rows)):
                            $isVerified = ($row['status'] ?? 'pending') === 'verified';
                            $totalKas  += $row['Nominal'];
                    ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-5 text-sm text-slate-500 text-center"><?= $row['Tanggal'] ?></td>
                        <td class="p-5 text-sm text-slate-800"><?= htmlspecialchars($row['Keterangan']) ?></td>
                        <td class="p-5 text-center">
                            <?php if ($row['Kategori']): ?>
                            <span class="px-3 py-1 bg-emerald-50 border border-emerald-100 rounded-full text-[10px] font-bold text-emerald-700 uppercase">
                                <?= htmlspecialchars($row['Kategori']) ?>
                            </span>
                            <?php else: ?>
                            <span class="text-slate-300 text-xs">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-5 text-xs text-slate-500 text-center"><?= htmlspecialchars($row['nama_input'] ?? '-') ?></td>
                        <td class="p-5 text-center">
                            <?php if ($isVerified): ?>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold uppercase">Verified</span>
                            <?php else: ?>
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 border border-amber-200 rounded-full text-[10px] font-extrabold uppercase">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-5 text-right font-black text-rose-600"><?= Format::rupiah($row['Nominal']) ?></td>
                        <?php if (Auth::isBendahara()): ?>
                        <td class="p-5 text-center text-xs">
                            <div class="flex justify-center space-x-3">
                                <?php if (!$isVerified): ?>
                                <a href="edit_pengeluaran.php?jenis=kas&id=<?= $row['id'] ?>" class="text-blue-500 hover:text-blue-700 font-bold">Edit</a>
                                <a href="process_pengeluaran.php?aksi=verifikasi_kas&id=<?= $row['id'] ?>"
                                   onclick="return confirm('Verifikasi pengeluaran ini?')"
                                   class="text-purple-500 hover:text-purple-700 font-bold">Verifikasi</a>
                                <?php endif; ?>
                                <a href="process_pengeluaran.php?aksi=hapus_kas&id=<?= $row['id'] ?>"
                                   onclick="return confirm('Hapus data pengeluaran ini?')"
                                   class="text-rose-400 hover:text-rose-600 font-bold">Hapus</a>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                    <tr class="bg-emerald-50 border-t-2 border-emerald-200">
                        <td colspan="<?= Auth::isBendahara() ? 5 : 4 ?>" class="p-5 text-right text-xs font-extrabold text-slate-500 uppercase tracking-widest">Total Pengeluaran Kas</td>
                        <td class="p-5 text-right font-extrabold text-rose-600 text-lg"><?= Format::rupiah($totalKas) ?></td>
                        <?php if (Auth::isBendahara()): ?><td></td><?php endif; ?>
                    </tr>
                    <?php else: ?>
                    <tr><td colspan="<?= Auth::isBendahara() ? 7 : 6 ?>" class="p-10 text-center text-slate-400 italic">Belum ada data pengeluaran kas.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php else: ?>
         <h2 class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 mb-4">Rincian Sisa Dana Zakat dan Fidyah</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-10 mb-8">
            <?php
            $jenisData = [
                ['label' => 'Zakat Mal',       'value' => Format::rupiah($zis->getTotalPerJenis('Zakat Mal') - $zkt->getTotalPenyerahanPerJenis('Zakat Mal')), 'color' => 'text-blue-600'],
                ['label' => 'Zakat Produktif', 'value' => Format::rupiah($zis->getTotalPerJenis('Zakat Produktif') - $zkt->getTotalPenyerahanPerJenis('Zakat Produktif')), 'color' => 'text-blue-600'],
                ['label' => 'Fidyah',          'value' => Format::rupiah($zis->getTotalPerJenis('Fidyah') - $zkt->getTotalPenyerahanPerJenis('Fidyah')), 'color' => 'text-blue-600'],
                ['label' => 'Fitrah (Rp)',     'value' => Format::rupiah($zis->getTotalPerJenis('Zakat Fitrah', Format::SATUAN_UANG) - $zkt->getTotalPenyerahanPerJenis('Zakat Fitrah', Format::SATUAN_UANG)), 'color' => 'text-blue-600'],
                ['label' => 'Fitrah (Kg)',     'value' => $zis->getTotalPerJenis('Zakat Fitrah', Format::SATUAN_BERAS) - $zkt->getTotalPenyerahanPerJenis('Zakat Fitrah', Format::SATUAN_BERAS) . ' Kg', 'color' => 'text-rose-500'],
            ];
            foreach ($jenisData as $item):
            ?>
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase"><?= $item['label'] ?></p>
                <p class="font-bold <?= $item['color'] ?> text-sm mt-1"><?= $item['value'] ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="flex justify-between items-center mb-5">
            <div>
                <h2 class="text-xl font-extrabold text-blue-900">Penyerahan Zakat & Fidyah</h2>
                <p class="text-xs text-slate-400 mt-0.5">Zakat Mal → BAZNAS · Zakat Fitrah, Zakat Produktif & Fidyah → Asnaf</p>
            </div>
            <?php if (Auth::isBendahara()): ?>
            <a href="add_pengeluaran.php?jenis=zakat"
               class="bg-blue-700 text-white px-7 py-3 rounded-2xl text-sm font-bold hover:bg-blue-800 transition-all shadow-lg shadow-blue-100">
                + Catat Penyerahan Zakat
            </a>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-400 text-[11px] font-bold uppercase">
                    <tr>
                        <th class="p-5 tracking-widest text-center">Tanggal</th>
                        <th class="p-5 tracking-widest text-center">Jenis Zakat</th>
                        <th class="p-5 tracking-widest">Penerima</th>
                        <th class="p-5 tracking-widest">Keterangan</th>
                        <th class="p-5 tracking-widest text-center">Status</th>
                        <th class="p-5 tracking-widest text-right">Nominal</th>
                        <?php if (Auth::isBendahara()): ?>
                        <th class="p-5 tracking-widest text-center">Opsi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php
                    $rows    = $zkt->tampilSemua();
                    $totUang = 0;
                    $totBeras= 0;
                    if (mysqli_num_rows($rows) > 0):
                        while ($row = mysqli_fetch_assoc($rows)):
                            $isVerified = ($row['status'] ?? 'pending') === 'verified';
                            if ($row['Satuan'] === 'Rupiah') $totUang  += $row['Nominal'];
                            else                             $totBeras += $row['Nominal'];

                            $jenisColor = [
                                'Zakat Mal'       => 'bg-blue-50 text-blue-700 border-blue-100',
                                'Zakat Fitrah'    => 'bg-rose-50 text-rose-700 border-rose-100',
                                'Zakat Produktif' => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                'Fidyah'          => 'bg-amber-50 text-amber-700 border-amber-100',
                            ][$row['Jenis_Zakat']] ?? 'bg-slate-100 text-slate-600';
                    ?>
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="p-5 text-sm text-slate-500 text-center"><?= $row['Tanggal'] ?></td>
                        <td class="p-5 text-center">
                            <span class="px-3 py-1 border rounded-full text-[10px] font-extrabold uppercase <?= $jenisColor ?>">
                                <?= $row['Jenis_Zakat'] ?>
                            </span>
                        </td>
                        <td class="p-5 font-bold text-slate-800 text-sm"><?= htmlspecialchars($row['Penerima']) ?></td>
                        <td class="p-5 text-sm text-slate-500 italic"><?= htmlspecialchars($row['Keterangan'] ?? '-') ?></td>
                        <td class="p-5 text-center">
                            <?php if ($isVerified): ?>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-extrabold uppercase">Verified</span>
                            <?php else: ?>
                            <span class="px-3 py-1 bg-amber-100 text-amber-700 border border-amber-200 rounded-full text-[10px] font-extrabold uppercase">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-5 text-right font-black text-blue-700">
                            <?= ($row['Satuan'] === 'Rupiah') ? Format::rupiah($row['Nominal']) : number_format($row['Nominal'], 2) . ' Kg' ?>
                        </td>
                        <?php if (Auth::isBendahara()): ?>
                        <td class="p-5 text-center text-xs">
                            <div class="flex justify-center space-x-3">
                                <?php if (!$isVerified): ?>
                                <a href="edit_pengeluaran.php?jenis=zakat&id=<?= $row['id'] ?>" class="text-blue-500 hover:text-blue-700 font-bold">Edit</a>
                                <a href="process_pengeluaran.php?aksi=verifikasi_zakat&id=<?= $row['id'] ?>"
                                   onclick="return confirm('Verifikasi penyerahan ini?')"
                                   class="text-purple-500 hover:text-purple-700 font-bold">Verifikasi</a>
                                <?php endif; ?>
                                <a href="process_pengeluaran.php?aksi=hapus_zakat&id=<?= $row['id'] ?>"
                                   onclick="return confirm('Hapus data penyerahan ini?')"
                                   class="text-rose-400 hover:text-rose-600 font-bold">Hapus</a>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                    <tr class="bg-blue-50 border-t-2 border-blue-200">
                        <td colspan="<?= Auth::isBendahara() ? 4 : 3 ?>" class="p-5 text-right text-xs font-extrabold text-slate-500 uppercase tracking-widest">Total Diserahkan</td>
                        <td class="p-5 text-right font-extrabold text-blue-700 text-base"><?= Format::rupiah($totUang) ?></td>
                        <td class="p-5 text-right font-extrabold text-rose-600 text-base"><?= number_format($totBeras, 2) ?> Kg</td>
                        <?php if (Auth::isBendahara()): ?><td></td><?php endif; ?>
                    </tr>
                    <?php else: ?>
                    <tr><td colspan="<?= Auth::isBendahara() ? 7 : 6 ?>" class="p-10 text-center text-slate-400 italic">Belum ada data penyerahan zakat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5">
                <p class="text-[10px] font-extrabold text-blue-600 uppercase tracking-widest mb-2">Rincian Penyerahan Zakat Mal</p>
                <p class="text-sm text-blue-800">Zakat Mal diserahkan kepada <strong>pihak BAZNAS</strong> setempat.</p>
                <p class="text-sm text-blue-700 font-bold mt-1">
                    Total diserahkan: <?= Format::rupiah($zkt->getTotalPenyerahanPerJenis('Zakat Mal')) ?>
                    <br> Sisa: <?= Format::rupiah($zis->getTotalPerJenis('Zakat Mal') - $zkt->getTotalPenyerahanPerJenis('Zakat Mal')) ?>
                </p>
            </div>
            <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5">
                <p class="text-[10px] font-extrabold text-amber-600 uppercase tracking-widest mb-2">Rincian Penyerahan Zakat Fitrah, Produktif & Fidyah</p>
                <p class="text-sm text-amber-800">Diserahkan kepada <strong>golongan asnaf</strong> (8 asnaf).</p>
                <p class="text-sm text-amber-700 font-bold mt-1">
                    Fitrah Rp diserahkan: <?= Format::rupiah($zkt->getTotalPenyerahanPerJenis('Zakat Fitrah')) ?>
                    <br> Fitrah Kg diserahkan: <?= number_format($zkt->getTotalPenyerahanPerJenis('Zakat Fitrah', 'Kg Beras'), 2) ?> Kg
                    <br> Fidyah diserahkan: <?= Format::rupiah($zkt->getTotalPenyerahanPerJenis('Fidyah')) ?>
                    <br> Zakat Produktif diserahkan: <?= Format::rupiah($zkt->getTotalPenyerahanPerJenis('Zakat Produktif')) ?>
                </p>
            </div>
        </div>
        <?php endif; ?>
        <footer class="mt-12 text-center">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.3em]">&copy; Sistem Informasi Manajemen ZIS Masjid Agung Al-Muawwanah Sanggau</p>
        </footer>
    </div>
</body>
</html>