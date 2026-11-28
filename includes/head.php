<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
  <?php
  $pageTitles = [
    'dashboard'  => 'Dashboard Utama',
    'anggota'    => 'Daftar Shohibul',
    'setoran'    => 'Catat Setoran',
    'riwayat'    => 'Riwayat Setoran',
    'kelompok'   => 'Kelompok Qurban',
    'tahap'      => 'Tahap Aktif',
    'rekap'      => 'Rekapitulasi Setoran',
    'pengguna'   => 'Manajemen Pengguna',
    'pengaturan' => 'Pengaturan Sistem'
  ];
  $activeTitle = $pageTitles[$page ?? ''] ?? 'Manajemen Tabungan Qurban';
  ?>
  <title><?= htmlspecialchars($activeTitle) ?> - QurbanKu</title>
  <link rel="icon" type="image/svg+xml" href="../assets/favicon.svg?v=<?= filemtime(__DIR__ . '/../assets/favicon.svg') ?>"/>
  <script src="../assets/css/tailwind.js?v=<?= filemtime(__DIR__ . '/../assets/css/tailwind.js') ?>"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>window.lucide || document.write('<script src="../assets/js/vendor/lucide.js"><\/script>')</script>
  <style>
    * { -webkit-tap-highlight-color: transparent; box-sizing: border-box; }
    html, body {
      height: 100%;
      margin: 0;
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: #f8fafc;
    }
    #qurbanku-app-root { display: block; min-height: 100vh; }
    #qurbanku-app-root > aside {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: 240px;
      overflow-y: auto;
      z-index: 40;
    }
    #qurbanku-app-root > main {
      margin-left: 240px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .desktop-topbar {
      position: sticky !important;
      top: 0 !important;
      z-index: 30 !important;
      background: rgba(255, 255, 255, 0.96) !important;
      backdrop-filter: blur(12px) !important;
      -webkit-backdrop-filter: blur(12px) !important;
      border-bottom: 1px solid rgba(226, 232, 240, 0.9) !important;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04) !important;
    }

    /* Hapus semua footer */
    .app-footer, #app-footer-bar, footer { display: none !important; }

    /* ============================================================ */
    /* MOBILE APPS VIEW (< 1024px)                                  */
    /* ============================================================ */
    @media (max-width: 1023px) {
      /* Hilangkan sidebar desktop vertikal */
      #app-sidebar, #sidebar-backdrop { display: none !important; }
      #qurbanku-app-root > aside { display: none !important; }
      #qurbanku-app-root > main { margin-left: 0 !important; width: 100% !important; min-height: 100vh; }
      #qurbanku-app-root > main > .flex-1 {
        padding: 12px 14px 84px 14px !important; /* ruang ekstra untuk bottom nav */
      }

      /* Desktop topbar hide, mobile app bar show */
      .desktop-topbar { display: none !important; }
      .mobile-topbar { display: flex !important; }

      /* Sembunyikan SEMUA tabel di mobile */
      .mobile-hide, table:not(.rekap-table-target), .overflow-x-auto:not(.rekap-scroll-mobile) { display: none !important; }
      .rekap-scroll-mobile { display: block !important; }
      .rekap-scroll-mobile table { display: table !important; }

      /* Tampilkan cards container */
      .mobile-cards { display: flex !important; flex-direction: column; gap: 12px; }

      /* Stat cards mobile: jadikan 2 kolom compact */
      #dashboard-stats {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 10px !important;
      }
    }

    @media (min-width: 1024px) {
      .mobile-topbar { display: none !important; }
      .desktop-topbar { display: flex !important; }
      .mobile-cards { display: none !important; }
      #mobile-bottom-nav { display: none !important; }
      #mobile-menu-drawer { display: none !important; }
      #mobile-menu-backdrop { display: none !important; }
    }

    /* ============================================================ */
    /* BOTTOM NAVIGATION BAR (MOBILE ONLY)                          */
    /* ============================================================ */
    #mobile-bottom-nav {
      display: none;
      position: fixed;
      bottom: 0; left: 0; right: 0;
      background: #ffffff;
      border-top: 1px solid #f1f5f9;
      box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.06);
      z-index: 50;
      height: 64px;
      padding: 6px 8px;
    }
    @media (max-width: 1023px) {
      #mobile-bottom-nav {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        align-items: center;
      }
      #mobile-bottom-nav.nav-3 {
        grid-template-columns: repeat(3, 1fr);
      }
    }
    #mobile-bottom-nav a {
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      gap: 3px; color: #94a3b8; font-size: 10px; font-weight: 600;
      text-decoration: none; padding: 4px; border-radius: 12px;
      transition: all .2s ease;
    }
    #mobile-bottom-nav a.active {
      color: #059669;
      font-weight: 700;
    }
    #mobile-bottom-nav a i {
      font-size: 18px;
      transition: transform .2s ease;
    }
    #mobile-bottom-nav a.active i {
      transform: translateY(-2px);
    }
    #mobile-bottom-nav a .nav-dot {
      width: 4px; height: 4px; border-radius: 999px; background: #059669;
      margin-top: 1px; display: none;
    }
    #mobile-bottom-nav a.active .nav-dot { display: block; }

    /* ============================================================ */
    /* MOBILE GRID MENU STYLING (ALA GOJEK / SUPERAPP)               */
    /* ============================================================ */
    .app-menu-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px 8px;
      padding: 16px 12px;
      background: #ffffff;
      border-radius: 20px;
      border: 1px solid #f1f5f9;
      box-shadow: 0 1px 4px rgba(0,0,0,0.03);
    }
    .app-menu-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      gap: 6px;
      text-decoration: none;
      transition: transform 0.15s ease;
    }
    .app-menu-item:active {
      transform: scale(0.92);
    }
    .app-menu-icon {
      width: 46px;
      height: 46px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.06);
      position: relative;
    }
    .app-menu-label {
      font-size: 10px;
      font-weight: 600;
      color: #334155;
      line-height: 1.2;
    }

    /* ============================================================ */
    /* MOBILE CARDS (TRANSAKSI / ANGGOTA / KELOMPOK)                */
    /* ============================================================ */
    .mob-card {
      background: #ffffff;
      border: 1px solid #f1f5f9;
      border-radius: 18px;
      padding: 14px 16px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
      position: relative;
      overflow: hidden;
      transition: all 0.2s;
    }
    .mob-card:active {
      background: #f8fafc;
    }
    .mob-card-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 8px;
    }
    .mob-card-title {
      font-size: 13px;
      font-weight: 700;
      color: #0f172a;
    }
    .mob-card-subtitle {
      font-size: 11px;
      color: #64748b;
    }
    .mob-card-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 6px;
      font-size: 11px;
    }
    .mob-card-label {
      color: #94a3b8;
      font-weight: 600;
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: .03em;
    }
    .mob-card-val {
      color: #1e293b;
      font-weight: 600;
    }
    .mob-card-actions {
      display: flex;
      gap: 8px;
      margin-top: 12px;
      padding-top: 10px;
      border-top: 1px solid #f8fafc;
    }
    .mob-card-actions button {
      flex: 1;
      padding: 8px 12px;
      font-size: 11px;
      font-weight: 700;
      border-radius: 12px;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      transition: opacity 0.15s;
    }
    .mob-card-actions button:active { opacity: 0.8; }

    /* Custom scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen" data-page="<?= htmlspecialchars($page ?? '') ?>">
<div class="flex flex-col min-h-screen text-sm" id="qurbanku-app-root">
