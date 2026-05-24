<!DOCTYPE html>
<?php
include 'connect.php';
include 'auth.php';
include 'functions.php';
Auth::requireRole([Auth::ROLE_AMIL, Auth::ROLE_BENDAHARA]);
?>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data ZIS — Masjid Agung Al-Muawwanah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-700 min-h-screen">

<?php 
include 'navbar.php'; 
?>

<div class="max-w-2xl mx-auto p-6 md:p-8">
     <div class="bg-white rounded-[2.5rem] shadow-lg overflow-hidden">  
        <div class="bg-emerald-900 p-8 md:p-10 text-white relative overflow-hidden">
            <div class="relative z-10">
                <span class="bg-emerald-500/20 text-emerald-300 py-1 px-3 rounded-full text-[10px] font-bold uppercase tracking-widest border border-emerald-500/30">Formulir Baru</span>
                <h2 class="text-3xl md:text-4xl font-extrabold mt-3 tracking-tight">Input Data ZIS</h2>
                <p class="text-emerald-100/70 text-sm mt-2">Mohon pastikan data muzakki/donatur diisi dengan benar!</p>
            </div>
        <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-800 rounded-full opacity-50"></div>
    </div>

    <form action="process.php" method="POST" class="p-8 md:p-10 space-y-7">
        <input type="hidden" name="aksi" value="tambah">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Tanggal Penerimaan</label>
                <input type="date" name="Tanggal" value="<?= date('Y-m-d') ?>" 
                    class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium" required>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Kategori ZIS</label>
                <select name="Jenis_ZIS" class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all cursor-pointer font-medium">
                    <option>Infaq</option>
                    <option>Sedekah</option>
                    <option>Zakat Fitrah</option>
                    <option>Zakat Mal</option>
                    <option>Zakat Produktif</option>
                    <option>Fidyah</option>
                </select>
            </div>
        </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Nama Muzakki / Donatur</label>
                <input type="text" name="Nama" placeholder="Diisi dengan nama lengkap..." 
                    class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium" required>
            </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Kontak (HP/WA)</label>
                <input type="text" name="Kontak" placeholder="08xxxxxxxxxx" 
                        class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium">
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Nominal/Jumlah</label>
                <div class="flex space-x-2">
                    <input type="number" step="0.01" name="Nominal" placeholder="0.00" 
                        class="w-2/3 px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium text-emerald-700" required>
                    <select name="Satuan" class="w-1/3 px-3 py-4 rounded-2xl border border-slate-200 bg-slate-100 focus:bg-white focus:border-emerald-500 outline-none transition-all text-xs font-medium cursor-pointer">
                        <option>Rupiah</option>
                        <option>Kg Beras</option>
                    </select>
                </div>
            </div>
        </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.15em] mb-2 ml-1">Alamat</label>
                <textarea name="Alamat" rows="2" placeholder="Domisili atau alamat singkat..." 
                    class="w-full px-5 py-4 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-medium"></textarea>
            </div>
            <div class="pt-4 space-y-4">
                <button type="submit" 
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-5 rounded-2xl transition-all uppercase tracking-[0.2em] text-sm active:scale-[0.98]">
                    Simpan Transaksi
                </button>
                <a href="index.php" class="block text-center text-slate-400 hover:text-rose-500 font-bold text-xs uppercase tracking-widest transition-colors">
                     &larr; Batalkan dan Kembali
                </a>
            </div>
    </form>
    </div>
</div>

</body>
</html>