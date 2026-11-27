<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: ../index.php'); exit; }
$page = 'dashboard';
include '../includes/head.php';
include '../includes/sidebar_admin.php';
include '../includes/topbar.php';
?>
<section class="space-y-4 md:space-y-6" id="tab-dashboard">
  <?php
  $loginSuccess = $_SESSION['login_success'] ?? null;
  unset($_SESSION['login_success']);
  ?>
  <?php if ($loginSuccess): ?>
  <script>document.addEventListener('DOMContentLoaded',function(){setTimeout(function(){toast(<?= json_encode($loginSuccess) ?>,'success')},300)});</script>
  <?php endif; ?>

  <!-- 1. HERO WALLET CARD (ALA MOBILE BANKING) -->
  <div id="mobile-wallet-hero"></div>

  <!-- 2. QUICK APP MENU GRID (ALA GOJEK / SUPERAPP) - Tampil di Mobile/Tablet -->
  <div class="block lg:hidden">
    <div class="flex items-center justify-between mb-2.5 px-1">
      <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Layanan Utama</h3>
      <span class="text-[10px] font-semibold text-emerald-600">8 Menu</span>
    </div>
    <div class="app-menu-grid">
      <a href="setoran.php" class="app-menu-item">
        <div class="app-menu-icon bg-emerald-500 text-white shadow-emerald-200">
          <i class="fa-solid fa-money-bill-transfer"></i>
        </div>
        <span class="app-menu-label font-bold text-emerald-950">Catat Setor</span>
      </a>
      <a href="riwayat.php" class="app-menu-item">
        <div class="app-menu-icon bg-sky-500 text-white shadow-sky-200">
          <i class="fa-solid fa-receipt"></i>
        </div>
        <span class="app-menu-label">Riwayat</span>
      </a>
      <a href="anggota.php" class="app-menu-item">
        <div class="app-menu-icon bg-teal-500 text-white shadow-teal-200">
          <i class="fa-solid fa-users"></i>
        </div>
        <span class="app-menu-label">Shohibul</span>
      </a>
      <a href="kelompok.php" class="app-menu-item">
        <div class="app-menu-icon bg-amber-500 text-white shadow-amber-200">
          <i class="fa-solid fa-people-group"></i>
        </div>
        <span class="app-menu-label">Kelompok</span>
      </a>
      <a href="rekap.php" class="app-menu-item">
        <div class="app-menu-icon bg-indigo-500 text-white shadow-indigo-200">
          <i class="fa-solid fa-table-list"></i>
        </div>
        <span class="app-menu-label">Rekap Matriks</span>
      </a>
      <a href="tahap.php" class="app-menu-item">
        <div class="app-menu-icon bg-violet-500 text-white shadow-violet-200">
          <i class="fa-solid fa-calendar-check"></i>
        </div>
        <span class="app-menu-label">Tahap</span>
      </a>
      <a href="pengguna.php" class="app-menu-item">
        <div class="app-menu-icon bg-rose-500 text-white shadow-rose-200">
          <i class="fa-solid fa-user-shield"></i>
        </div>
        <span class="app-menu-label">Pengguna</span>
      </a>
      <a href="pengaturan.php" class="app-menu-item">
        <div class="app-menu-icon bg-slate-700 text-white shadow-slate-200">
          <i class="fa-solid fa-gear"></i>
        </div>
        <span class="app-menu-label">Pengaturan</span>
      </a>
    </div>
  </div>

  <!-- 3. RINGKASAN STATISTIK (DESKTOP: 4 KOLOM, MOBILE: 2x2 COMPACT GRID) -->
  <div>
    <div class="flex items-center justify-between mb-2.5 px-1 md:hidden">
      <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Ringkasan Tabungan</h3>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4" id="dashboard-stats"></div>
  </div>

  <!-- 4. KEMAJUAN KELOMPOK & STATUS -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    <div class="lg:col-span-2 bg-white p-4 md:p-6 rounded-2xl border border-slate-100 shadow-xs space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-xs md:text-sm font-bold text-slate-900 flex items-center gap-2">
          <i class="fa-solid fa-kaaba text-emerald-600"></i> Kemajuan Kelompok
        </h3>
        <a href="kelompok.php" class="text-[10px] md:text-xs font-bold text-emerald-600 hover:text-emerald-700">Lihat Semua</a>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3" id="dashboard-group-progress"></div>
    </div>
    <div class="bg-white p-4 md:p-6 rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between space-y-4" id="personal-status-box">
      <div class="space-y-4">
        <h3 class="text-xs md:text-sm font-bold text-slate-900 flex items-center gap-2">
          <i class="fa-solid fa-chart-line text-emerald-600"></i> Akumulasi Tabungan
        </h3>
        <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100/50 space-y-3" id="personal-card-details"></div>
      </div>
    </div>
  </div>
</section>
<?php include '../includes/modals.php'; include '../includes/footer.php'; ?>
