<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';

Auth::requireLogin();

if (!Auth::canEdit()) {
    header("Location: index.php?error=akses_ditolak");
    exit;
}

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
    die("Data tidak ditemukan!");
}

if (($data['status'] ?? 'pending') === 'verified') {
    header("Location: index.php?error=data_verified");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data — <?= htmlspecialchars($data['Nama']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">

    <?php include 'navbar.php'; ?>

    <div class="max-w-2xl mx-auto p-6 md:p-8">
        <div class="mb-6">
            <a href="index.php" class="text-emerald-700 font-bold text-sm flex items-center hover:text-emerald-900 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Batal & Kembali
            </a>
            <br>
        <div class="bg-white rounded-[2.5rem] shadow-lg overflow-hidden">  
        <div class="bg-emerald-900 p-6 md:p-10 text-white relative overflow-hidden">    
            <h1 class="text-3xl md:text-4xl font-extrabold mt-2 tracking-tight">Perbarui Informasi</h1>
            <p class="text-emerald-100/70 text-sm mt-2">Silakan ubah formulir di bawah untuk memperbarui data! Pastikan data yang diisikan sudah benar sebelum disimpan.</p>
        </div>

        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
            <form action="process.php" method="POST" class="p-8 md:p-10 space-y-6">
                <input type="hidden" name="aksi" value="edit">
                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal Transaksi</label>
                        <input type="date" name="Tanggal" value="<?= $data['Tanggal']; ?>" required
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Kategori ZIS</label>
                        <select name="Jenis_ZIS" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                            <?php foreach (['Infaq','Sedekah','Zakat Fitrah','Zakat Mal','Zakat Produktif','Fidyah'] as $j): ?>
                            <option value="<?= $j ?>" <?= ($data['Jenis_ZIS'] == $j) ? 'selected' : '' ?>><?= $j ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Muzakki / Donatur</label>
                    <input type="text" name="Nama" value="<?= htmlspecialchars($data['Nama']); ?>" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">No. WhatsApp/HP</label>
                        <input type="text" name="Kontak" value="<?= htmlspecialchars($data['Kontak'] ?? ''); ?>"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all">
                    </div>
                    <div>
                        <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Satuan</label>
                        <div class="flex space-x-4 mt-3">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="Satuan" value="<?= Format::SATUAN_UANG ?>"
                                       <?= ($data['Satuan'] == Format::SATUAN_UANG) ? 'checked' : ''; ?>
                                       class="mr-2 text-emerald-600">
                                <span class="text-sm font-medium text-slate-700">Rupiah (Rp)</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="Satuan" value="<?= Format::SATUAN_BERAS ?>"
                                       <?= ($data['Satuan'] == Format::SATUAN_BERAS) ? 'checked' : ''; ?>
                                       class="mr-2 text-emerald-600">
                                <span class="text-sm font-medium text-slate-700">Kg Beras</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Alamat Lengkap</label>
                    <textarea name="Alamat" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 outline-none transition-all"><?= htmlspecialchars($data['Alamat'] ?? ''); ?></textarea>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <label class="block mb-2 text-xs font-bold text-emerald-700 uppercase tracking-widest">Nominal / Jumlah</label>
                    <input type="number" step="0.01" name="Nominal" value="<?= $data['Nominal']; ?>" required
                           class="w-full px-4 py-4 rounded-xl border border-slate-200 text-2xl font-black text-slate-700 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all">
                </div>

                <div class="pt-4">
                    <button type="submit" 
                            class="w-full bg-emerald-900 text-white py-4 rounded-2xl font-extrabold text-sm uppercase tracking-widest hover:bg-emerald-800 transition-all active:scale-[0.98]">
                        Simpan Perubahan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>