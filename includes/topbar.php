<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$isDashboard = ($currentPage === 'dashboard');
$userRole = $_SESSION['user']['role'] ?? 'shohibul';
$userName = $_SESSION['user']['data']['nama'] ?? ($_SESSION['user']['nama'] ?? 'Pengguna');
$userInitial = strtoupper(mb_substr($userName, 0, 1));
?>
<!-- MAIN CONTENT AREA -->
<main class="flex-1 flex flex-col min-w-0 overflow-y-auto custom-scrollbar relative">

  <!-- ========================================== -->
  <!-- 1. DESKTOP TOPBAR (lg:flex, hidden on mobile) -->
  <!-- ========================================== -->
  <header class="desktop-topbar sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-6 py-3.5 items-center justify-between no-print shadow-xs shrink-0">
    <div class="flex items-center gap-3">
      <div>
        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 block" id="header-subtitle">Ringkasan Tabungan</span>
        <h2 class="text-base font-extrabold text-slate-900 leading-tight" id="header-title">Dashboard</h2>
      </div>
    </div>
    <div class="hidden lg:flex items-center gap-2" id="header-tahap-badge"></div>
    <div class="flex items-center gap-4">
      <div class="text-right hidden lg:block mr-1">
        <p class="text-xs font-bold text-slate-800" id="header-clock-date">-</p>
        <p class="text-[10px] text-slate-400 font-medium" id="header-clock-time">-</p>
      </div>
      <div class="text-right hidden lg:block">
        <p class="text-xs font-bold text-slate-800" id="header-user-display"><?= htmlspecialchars($userName) ?></p>
        <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider" id="header-user-role"><?= $userRole === 'admin' ? 'Pengurus' : 'Shohibul' ?></p>
      </div>
      <button type="button" onclick="confirmLogout()" class="px-3 py-1.5 text-xs font-bold rounded-xl text-red-600 hover:bg-red-50 transition flex items-center gap-1.5 border border-red-100 hover:border-red-200">
        <i class="w-3.5 h-3.5" data-lucide="log-out"></i>
        <span>Keluar</span>
      </button>
    </div>
  </header>

  <!-- ========================================== -->
  <!-- 2. MOBILE APP TOPBAR (flex on mobile, hidden on lg) -->
  <!-- ========================================== -->
  <header class="mobile-topbar sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-100 px-4 py-2.5 items-center justify-between no-print shrink-0 shadow-xs">
    <?php if ($isDashboard): ?>
      <!-- Dashboard Mobile App Header: Avatar + Greeting -->
      <div class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-full bg-emerald-600 text-white font-extrabold flex items-center justify-center text-sm shadow-sm ring-2 ring-emerald-100">
          <?= htmlspecialchars($userInitial) ?>
        </div>
        <div>
          <div class="flex items-center gap-1.5">
            <span class="text-[10px] font-semibold text-slate-400">Assalamu'alaikum</span>
            <span class="px-1.5 py-0.2 bg-emerald-50 text-emerald-700 font-bold text-[9px] rounded-full border border-emerald-100 uppercase"><?= $userRole === 'admin' ? 'Pengurus' : 'Shohibul' ?></span>
          </div>
          <h1 class="text-xs font-bold text-slate-900 leading-tight truncate max-w-[170px]"><?= htmlspecialchars($userName) ?></h1>
        </div>
      </div>
    <?php else: ?>
      <!-- Subpage Mobile App Header: Back Button + Title -->
      <div class="flex items-center gap-2.5">
        <a href="dashboard.php" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition">
          <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
          <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-600" id="header-subtitle-mob">QurbanKu</span>
          <h1 class="text-xs font-bold text-slate-900 leading-tight" id="header-title-mob">Halaman</h1>
        </div>
      </div>
    <?php endif; ?>

    <!-- Action Right: Grid Menu Sheet Button & Logout -->
    <div class="flex items-center gap-1.5">
      <button type="button" onclick="openMobileMenuSheet()" class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 flex items-center justify-center transition shadow-xs" title="Menu Layanan">
        <i class="fa-solid fa-shapes text-xs"></i>
      </button>
      <button type="button" onclick="confirmLogout()" class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition" title="Log Out">
        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
      </button>
    </div>
  </header>

  <div class="flex-1 p-4 md:p-6 overflow-x-hidden">
