<!-- DESKTOP SIDEBAR ONLY (lg:flex, hidden on mobile) -->
<aside class="hidden lg:flex fixed inset-y-0 left-0 w-60 bg-emerald-950 text-white flex-col justify-between shrink-0 shadow-xl z-40 no-print" id="app-sidebar">
  
  <!-- Header Logo & Menu Utama -->
  <div class="flex-1 flex flex-col min-h-0 overflow-y-auto custom-scrollbar">
    <div class="p-5 border-b border-emerald-900/60 flex items-center justify-between shrink-0">
      <div class="flex items-center gap-3">
        <div class="bg-emerald-800 p-2.5 rounded-xl flex items-center justify-center text-amber-300 shadow-md">
          <i class="fa-solid fa-kaaba text-lg"></i>
        </div>
        <div>
          <h1 class="font-bold text-base leading-tight tracking-wide">Qurban<span class="text-amber-300">Ku</span></h1>
          <span class="text-[10px] text-emerald-400 font-medium uppercase tracking-wider">Manajer Tabungan</span>
        </div>
      </div>
    </div>
    <nav class="p-3.5 flex flex-col gap-1.5 flex-1">
      <?php
      $current = basename($_SERVER['PHP_SELF']);
      function navItem($href, $icon, $label, $isCurrent) {
        $active = $isCurrent ? 'bg-emerald-800 text-white shadow-xs font-bold' : 'text-emerald-100/90 hover:bg-emerald-900/60 hover:text-white font-medium';
        return "<a href=\"$href\" class=\"flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs transition $active w-full\"><i class=\"w-4 h-4 shrink-0\" data-lucide=\"$icon\"></i><span>$label</span></a>";
      }
      echo navItem('dashboard.php', 'layout-dashboard', 'Dashboard Utama', $current === 'dashboard.php');
      echo navItem('tahap.php', 'layers', 'Tahap Aktif', $current === 'tahap.php');
      echo navItem('kelompok.php', 'users-2', 'Kelompok Qurban', $current === 'kelompok.php');
      echo navItem('anggota.php', 'user-plus', 'Anggota Shohibul', $current === 'anggota.php');
      echo navItem('pengguna.php', 'users', 'Pengguna', $current === 'pengguna.php');
      echo navItem('setoran.php', 'banknote', 'Catat Setoran', $current === 'setoran.php');
      echo navItem('riwayat.php', 'receipt-text', 'Riwayat Setoran', $current === 'riwayat.php');
      echo navItem('rekap.php', 'table-properties', 'Rekapitulasi', $current === 'rekap.php');
      ?>
    </nav>
  </div>

  <!-- Menu Bawah: Pengaturan & Keluar -->
  <div class="p-3.5 border-t border-emerald-900/60 flex flex-col gap-1.5 shrink-0">
    <?= navItem('pengaturan.php', 'settings', 'Pengaturan', $current === 'pengaturan.php') ?>
    <button type="button" onclick="confirmLogout()" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-medium text-rose-300 hover:bg-rose-950/40 hover:text-rose-200 transition w-full text-left">
      <i class="w-4 h-4 shrink-0" data-lucide="log-out"></i>
      <span>Keluar</span>
    </button>
  </div>

</aside>

<!-- ======================================================= -->
<!-- BOTTOM NAVIGATION (MOBILE ONLY)                         -->
<!-- ======================================================= -->
<?php
$cur = basename($_SERVER['PHP_SELF']);
function mobNav($href, $iconClass, $label, $isActive, $isAction = false) {
  $activeClass = $isActive ? 'active' : '';
  $click = $isAction ? "onclick=\"event.preventDefault(); openMobileMenuSheet();\"" : "";
  return "<a href=\"$href\" class=\"$activeClass\" $click>
            <i class=\"fa-solid $iconClass\"></i>
            <span>$label</span>
            <span class=\"nav-dot\"></span>
          </a>";
}
?>
<nav id="mobile-bottom-nav">
  <?= mobNav('dashboard.php', 'fa-house', 'Beranda', $cur === 'dashboard.php') ?>
  <?= mobNav('setoran.php', 'fa-hand-holding-dollar', 'Setoran', $cur === 'setoran.php') ?>
  <?= mobNav('anggota.php', 'fa-users', 'Shohibul', $cur === 'anggota.php') ?>
  <?= mobNav('rekap.php', 'fa-chart-pie', 'Rekap', $cur === 'rekap.php') ?>
  <?= mobNav('#', 'fa-shapes', 'Menu', false, true) ?>
</nav>

<!-- ======================================================= -->
<!-- MOBILE GRID MENU SHEET (BOTTOM DRAWER POPUP)             -->
<!-- ======================================================= -->
<div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-[9990] hidden transition-opacity" id="mobile-menu-backdrop" onclick="closeMobileMenuSheet()"></div>
<div class="fixed bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-[9995] transition-transform duration-300 translate-y-full p-5 max-h-[85vh] overflow-y-auto hidden" id="mobile-menu-drawer">
  <!-- Drawer Header -->
  <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
    <div class="flex items-center gap-2">
      <div class="w-2 h-6 bg-emerald-600 rounded-full"></div>
      <div>
        <h3 class="text-sm font-extrabold text-slate-900">Semua Layanan</h3>
        <p class="text-[10px] text-slate-400">Pilih menu fitur QurbanKu</p>
      </div>
    </div>
    <button type="button" onclick="closeMobileMenuSheet()" class="w-7 h-7 rounded-full bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center">
      <i class="fa-solid fa-xmark text-xs"></i>
    </button>
  </div>

  <!-- MENU GRID (4 Kolom ala SuperApp) -->
  <div class="grid grid-cols-4 gap-3 text-center py-2">
    <a href="dashboard.php" class="app-menu-item">
      <div class="app-menu-icon bg-emerald-50 text-emerald-600"><i class="fa-solid fa-house"></i></div>
      <span class="app-menu-label">Beranda</span>
    </a>
    <a href="setoran.php" class="app-menu-item">
      <div class="app-menu-icon bg-sky-50 text-sky-600"><i class="fa-solid fa-money-bill-transfer"></i></div>
      <span class="app-menu-label">Catat Setor</span>
    </a>
    <a href="riwayat.php" class="app-menu-item">
      <div class="app-menu-icon bg-indigo-50 text-indigo-600"><i class="fa-solid fa-receipt"></i></div>
      <span class="app-menu-label">Riwayat</span>
    </a>
    <a href="anggota.php" class="app-menu-item">
      <div class="app-menu-icon bg-teal-50 text-teal-600"><i class="fa-solid fa-users"></i></div>
      <span class="app-menu-label">Shohibul</span>
    </a>
    <a href="kelompok.php" class="app-menu-item">
      <div class="app-menu-icon bg-amber-50 text-amber-600"><i class="fa-solid fa-people-group"></i></div>
      <span class="app-menu-label">Kelompok</span>
    </a>
    <a href="tahap.php" class="app-menu-item">
      <div class="app-menu-icon bg-violet-50 text-violet-600"><i class="fa-solid fa-calendar-check"></i></div>
      <span class="app-menu-label">Tahap</span>
    </a>
    <a href="rekap.php" class="app-menu-item">
      <div class="app-menu-icon bg-blue-50 text-blue-600"><i class="fa-solid fa-table-list"></i></div>
      <span class="app-menu-label">Rekapitulasi</span>
    </a>
    <a href="pengguna.php" class="app-menu-item">
      <div class="app-menu-icon bg-rose-50 text-rose-600"><i class="fa-solid fa-user-shield"></i></div>
      <span class="app-menu-label">Pengguna</span>
    </a>
    <a href="pengaturan.php" class="app-menu-item">
      <div class="app-menu-icon bg-slate-100 text-slate-700"><i class="fa-solid fa-gear"></i></div>
      <span class="app-menu-label">Pengaturan</span>
    </a>
  </div>
</div>

<script>
function openMobileMenuSheet() {
  var b = document.getElementById('mobile-menu-backdrop');
  var d = document.getElementById('mobile-menu-drawer');
  if (b && d) {
    b.classList.remove('hidden');
    d.classList.remove('hidden');
    d.style.display = 'block';
    setTimeout(function() {
      d.classList.remove('translate-y-full');
    }, 10);
  }
}
function closeMobileMenuSheet() {
  var b = document.getElementById('mobile-menu-backdrop');
  var d = document.getElementById('mobile-menu-drawer');
  if (b && d) {
    d.classList.add('translate-y-full');
    setTimeout(function() {
      b.classList.add('hidden');
      d.classList.add('hidden');
      d.style.display = '';
    }, 250);
  }
}
</script>
