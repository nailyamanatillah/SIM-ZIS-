<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireRole([Auth::ROLE_BENDAHARA]);

$db   = new Database();
$conn = $db->getKoneksi();
$jenis = $_GET['jenis'] ?? 'kas';
$id    = (int)($_GET['id'] ?? 0);

if (!$id) { header("Location: pengeluaran.php"); exit; }

if ($jenis === 'kas') {
    $obj  = new PengeluaranKas($conn);
    $data = $obj->cariById($id);
} else {
    $obj  = new PenyerahanZakat($conn);
    $data = $obj->cariById($id);
}

if (!$data) { die("Data tidak ditemukan!"); }
if (($data['status'] ?? 'pending') === 'verified') {
    header("Location: pengeluaran.php?tab=$jenis&error=verified"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit <?= $jenis === 'kas' ? 'Pengeluaran Kas' : 'Penyerahan Zakat' ?> — SIM ZIS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

<?php include 'navbar.php'; ?>

<div class="max-w-2xl mx-auto p-6 md:p-8">
    <a href="pengeluaran.php?tab=<?= $jenis ?>" class="text-emerald-700 font-bold text-sm flex items-center hover:text-emerald-900 mb-6 transition-all">
        ← Batal & Kembali</a>
    <div class="bg-white rounded-[2.5rem] shadow-lg overflow-hidden">
        <div class="<?= $jenis === 'kas' ? 'bg-emerald-900' : 'bg-blue-900' ?> p-8 md:p-10 text-white">
            <h1 class="text-3xl font-extrabold tracking-tight">
                Edit <?= $jenis === 'kas' ? 'Pengeluaran Kas' : 'Penyerahan Zakat' ?>
            </h1>
            <p class="text-white/60 text-sm mt-2">Pastikan data yang diisikan sudah benar sebelum disimpan.</p>
        </div>

        <form action="process_pengeluaran.php" method="POST" class="p-8 md:p-10 space-y-6">
            <input type="hidden" name="aksi" value="<?= $jenis === 'kas' ? 'edit_kas' : 'edit_zakat' ?>">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</label>
                    <input type="date" name="Tanggal" value="<?= $data['Tanggal'] ?>" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                </div>
                <?php if ($jenis === 'kas'): ?>
                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori</label>
                    <select name="Kategori" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                        <option value="">— Pilih Kategori —</option>
                        <?php foreach (['Operasional','Renovasi & Pembangunan','Kegiatan Masjid','Administrasi','Lainnya'] as $k): ?>
                        <option <?= ($data['Kategori'] == $k) ? 'selected' : '' ?>><?= $k ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php else: ?>
                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenis Zakat</label>
                    <select name="Jenis_Zakat" required id="jenisZakatSel"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        <?php foreach (['Zakat Mal','Zakat Fitrah','Zakat Produktif','Fidyah'] as $j): ?>
                        <option value="<?= $j ?>" <?= ($data['Jenis_Zakat'] == $j) ? 'selected' : '' ?>><?= $j ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            <?php if ($jenis === 'zakat'): ?>
            <div>
                <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Penerima / Lembaga</label>
                <input type="text" name="Penerima" value="<?= htmlspecialchars($data['Penerima']) ?>" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
            <?php endif; ?>
            <div>
                <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Keterangan</label>
                <textarea name="Keterangan" rows="3" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all"><?= htmlspecialchars($data['Keterangan'] ?? '') ?></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Nominal</label>
                    <input type="number" step="0.01" name="Nominal" value="<?= $data['Nominal'] ?>" required
                        class="w-full px-4 py-4 rounded-xl border border-slate-200 text-2xl font-black focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all">
                </div>
                <?php if ($jenis === 'zakat'): ?>
                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Satuan</label>
                    <select name="Satuan" id="satuanSel" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        <option value="Rupiah" <?= ($data['Satuan'] === 'Rupiah') ? 'selected' : '' ?>>Rupiah (Rp)</option>
                        <option value="Kg Beras" <?= ($data['Satuan'] === 'Kg Beras') ? 'selected' : '' ?>>Kg Beras</option>
                    </select>
                </div>
                <?php endif; ?>
            </div>
            <div class="pt-4">
                <button type="submit"
                    class="w-full <?= $jenis === 'kas' ? 'bg-emerald-900 hover:bg-emerald-800' : 'bg-blue-900 hover:bg-blue-800' ?> text-white py-4 rounded-2xl font-extrabold text-sm uppercase tracking-widest transition-all active:scale-[0.98]">
                    Simpan Perubahan
                </button>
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