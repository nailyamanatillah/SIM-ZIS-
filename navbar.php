<?php 
$badge        = Auth::getRoleBadge();
$currentPage  = basename($_SERVER['PHP_SELF']);
$navItems = [
    ['href' => 'index.php',        'label' => 'Dashboard',    'roles' => ['amil','bendahara','ketua']],
    ['href' => 'pengeluaran.php',  'label' => 'Pengeluaran',  'roles' => ['bendahara','ketua']],
];
?>
<nav class="bg-white border-b border-slate-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
      
        <div class="flex items-center space-x-3">
            <div class="w-9 h-9 bg-emerald-700 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <div>
                <span class="font-extrabold text-emerald-900 text-sm leading-none">SIM ZIS</span>
                <p class="text-[9px] text-slate-400 font-medium uppercase tracking-wider">Al-Muawwanah Sanggau</p>
            </div>
        </div>

        <div class="hidden md:flex items-center space-x-1">
            <?php foreach ($navItems as $item):
                if (!in_array(Auth::getRole(), $item['roles'])) continue;
                $isActive = ($currentPage === $item['href']);
            ?>
            <a href="<?= $item['href'] ?>"
               class="px-3 py-2 text-xs font-bold rounded-xl transition-all
                      <?= $isActive
                            ? 'bg-emerald-700 text-white'
                            : 'text-slate-600 hover:text-emerald-700 hover:bg-emerald-50' ?>">
                <?= $item['label'] ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="flex items-center space-x-3">
            <div class="hidden sm:block text-right">
                <p class="text-sm font-bold text-slate-700 leading-none"><?= htmlspecialchars(Auth::getNama()) ?></p>
                <span class="inline-block mt-1 text-[9px] font-bold px-2 py-0.5 rounded-full border <?= $badge['color'] ?>">
                    <?= $badge['label'] ?>
                </span>
            </div>
            <div class="w-9 h-9 bg-slate-100 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <a href="logout.php"
               onclick="return confirm('Yakin ingin keluar dari sistem?')"
               class="flex items-center space-x-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 border border-rose-100 px-3 py-2 rounded-xl transition-all text-xs font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </div>
</nav>