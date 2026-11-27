<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'shohibul') { header('Location: ../index.php'); exit; }
$page = 'dashboard';
include '../includes/head.php';
include '../includes/sidebar_anggota.php';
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

  <!-- 1. HERO WALLET CARD SHOHIBUL -->
  <div id="dashboard-hero"></div>

  <!-- 2. QUICK APP MENU GRID SHOHIBUL (MOBILE/TABLET ONLY) -->
  <div class="block lg:hidden">
    <div class="flex items-center justify-between mb-2.5 px-1">
      <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Layanan Shohibul</h3>
    </div>
    <div class="app-menu-grid" style="grid-template-columns: repeat(3, 1fr);">
      <a href="dashboard.php" class="app-menu-item">
        <div class="app-menu-icon bg-emerald-500 text-white shadow-emerald-200">
          <i class="fa-solid fa-house"></i>
        </div>
        <span class="app-menu-label font-bold text-emerald-950">Beranda</span>
      </a>
      <a href="rekap.php" class="app-menu-item">
        <div class="app-menu-icon bg-blue-500 text-white shadow-blue-200">
          <i class="fa-solid fa-chart-pie"></i>
        </div>
        <span class="app-menu-label">Rekap Setoran</span>
      </a>
      <a href="riwayat.php" class="app-menu-item">
        <div class="app-menu-icon bg-indigo-500 text-white shadow-indigo-200">
          <i class="fa-solid fa-receipt"></i>
        </div>
        <span class="app-menu-label">Riwayat Saya</span>
      </a>
    </div>
  </div>

  <!-- 3. STAT CARDS (GRID 2x2 ON MOBILE) -->
  <div>
    <div class="flex items-center justify-between mb-2.5 px-1 md:hidden">
      <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Status Tabungan Anda</h3>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4" id="dashboard-stats"></div>
  </div>

  <!-- 4. KEMAJUAN KELOMPOK -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
    <div class="lg:col-span-2 bg-white p-4 md:p-6 rounded-2xl border border-slate-100 shadow-xs space-y-4">
      <h3 class="text-xs md:text-sm font-bold text-slate-900 flex items-center gap-2">
        <i class="fa-solid fa-kaaba text-emerald-600"></i> Kemajuan Kelompok Anda
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-3" id="dashboard-group-progress"></div>
    </div>
    <div class="bg-white p-4 md:p-6 rounded-2xl border border-slate-100 shadow-xs flex flex-col justify-between space-y-4" id="personal-status-box">
      <div class="space-y-4">
        <h3 class="text-xs md:text-sm font-bold text-slate-900 flex items-center gap-2">
          <i class="fa-solid fa-chart-line text-emerald-600"></i> Rincian Akun
        </h3>
        <div class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100/50 space-y-3" id="personal-card-details"></div>
      </div>
    </div>
  </div>
</section>
<?php include '../includes/modals.php'; include '../includes/footer.php'; ?>
