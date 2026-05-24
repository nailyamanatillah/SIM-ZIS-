<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireRole([Auth::ROLE_BENDAHARA]);

$jenis = $_GET['jenis'] ?? 'kas'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $jenis === 'kas' ? 'Tambah Pengeluaran Kas' : 'Catat Penyerahan Zakat' ?> — SIM ZIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-700 min-h-screen">

<?php include 'navbar.php'; ?>

<div class="max-w-2xl mx-auto p-6 md:p-8">
    <div class="bg-white rounded-[2.5rem] shadow-lg overflow-hidden">
        <div class="<?= $jenis === 'kas' ? 'bg-emerald-900' : 'bg-blue-900' ?> p-8 md:p-10 text-white relative overflow-hidden">
            <div class="relative z-10">
                <span class="<?= $jenis === 'kas' ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' : 'bg-blue-400/20 text-blue-200 border-blue-400/30' ?> py-1 px-3 rounded-full text-[10px] font-bold uppercase tracking-widest border block w-fit">
                    <?= $jenis === 'kas' ? 'Pengeluaran Kas' : 'Penyerahan Zakat / Fidyah' ?></span>
                <h2 class="text-3xl md:text-4xl font-extrabold mt-3 tracking-tight">
                    <?= $jenis === 'kas' ? 'Input Pengeluaran Kas' : 'Catat Penyerahan Zakat' ?></h2>
                <p class="text-white/60 text-sm mt-2">
                    <?= $jenis === 'kas'
                        ? 'Dana saldo kas yang digunakan untuk keperluan masjid'
                        : 'Penyerahan zakat kepada BAZNAS atau golongan asnaf' ?></p>
            </div>
            <div class="absolute -right-10 -top-10 w-40 h-40 <?= $jenis === 'kas' ? 'bg-emerald-800' : 'bg-blue-800' ?> rounded-full opacity-50"></div>
        </div>

        <form action="process_pengeluaran.php" method="POST" class="p-8 md:p-10 space-y-7">
            <input type="hidden" name="aksi" value="<?= $jenis === 'kas' ? 'tambah_kas' : 'tambah_zakat' ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Tanggal</label>
                    <input type="date" name="Tanggal" value="<?= date('Y-m-d') ?>" required
                        class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium">
                </div>

                <?php if ($jenis === 'kas'): ?>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Kategori Pengeluaran</label>
                    <select name="Kategori" class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all cursor-pointer font-medium">
                        <option value="">— Pilih Kategori —</option>
                        <option>Operasional</option>
                        <option>Renovasi & Pembangunan</option>
                        <option>Kegiatan Masjid</option>
                        <option>Administrasi</option>
                        <option>Lainnya</option>
                    </select>
                </div>
                <?php else: ?>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Jenis Zakat</label>
                    <select name="Jenis_Zakat" required id="jenisZakatSel"
                        class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all cursor-pointer font-medium">
                        <option value="Zakat Mal">Zakat Mal → ke BAZNAS</option>
                        <option value="Zakat Fitrah">Zakat Fitrah → ke Asnaf</option>
                        <option value="Zakat Produktif">Zakat Produktif → ke Asnaf</option>
                        <option value="Fidyah">Fidyah → ke Asnaf</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($jenis === 'zakat'): ?>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Nama Penerima / Lembaga</label>
                <input type="text" name="Penerima" placeholder="Contoh: BAZNAS Kab. Sanggau / Asnaf Fakir Miskin..." required
                    class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium">
            </div>
            <?php endif; ?>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Keterangan / Deskripsi</label>
                <textarea name="Keterangan" rows="3" required
                    placeholder="<?= $jenis === 'kas' ? 'Contoh: Pembelian karpet masjid...' : 'Contoh: Penyerahan zakat mal ke BAZNAS periode Ramadan 2026...' ?>"
                    class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium"></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Nominal</label>
                    <input type="number" step="0.01" name="Nominal" placeholder="0.00" required
                        class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium text-emerald-700 text-lg font-bold">
                </div>
                <?php if ($jenis === 'zakat'): ?>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Satuan</label>
                    <select name="Satuan" id="satuanSel" class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all cursor-pointer font-medium">
                        <option value="Rupiah">Rupiah (Rp)</option>
                        <option value="Kg Beras">Kg Beras</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            <div class="pt-4 space-y-4">
                <button type="submit"
                    class="w-full <?= $jenis === 'kas' ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-blue-600 hover:bg-blue-700' ?> text-white font-extrabold py-5 rounded-2xl transition-all uppercase tracking-[0.2em] text-sm active:scale-[0.98]">
                    Simpan Data
                </button>
                <a href="pengeluaran.php?tab=<?= $jenis ?>" class="block text-center text-slate-400 hover:text-rose-500 font-bold text-xs uppercase tracking-widest transition-colors">
                    ← Batalkan dan Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?php if ($jenis === 'zakat'): ?>
<script>
document.getElementById('jenisZakatSel').addEventListener('change', function() {
    const satuanSel = document.getElementById('satuanSel');
    if (this.value === 'Zakat Fitrah') {
        satuanSel.innerHTML = '<option value="Rupiah">Rupiah (Rp)</option><option value="Kg Beras">Kg Beras</option>';
    } else {
        satuanSel.innerHTML = '<option value="Rupiah">Rupiah (Rp)</option>';
    }
});
</script>
<?php endif; ?>

</body>
</html>