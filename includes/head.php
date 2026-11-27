<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" name="viewport"/>
  <title>QurbanKu - Sistem Manajemen Tabungan Qurban</title>
  <link rel="icon" type="image/svg+xml" href="../assets/favicon.svg?v=<?= filemtime(__DIR__ . '/../assets/favicon.svg') ?>"/>
  <script src="../assets/css/tailwind.js?v=<?= filemtime(__DIR__ . '/../assets/css/tailwind.js') ?>"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="../assets/fontawesome/css/all.min.css?v=<?= filemtime(__DIR__ . '/../assets/fontawesome/css/all.min.css') ?>" rel="stylesheet"/>
  <script src="../assets/js/vendor/lucide.js?v=<?= filemtime(__DIR__ . '/../assets/js/vendor/lucide.js') ?>"></script>
  <style>
    html, body { height: 100%; margin: 0; }
    #qurbanku-app-root { display: block; min-height: 100vh; }
    #qurbanku-app-root > aside { position: fixed; top: 0; left: 0; bottom: 0; width: 240px; overflow-y: auto; z-index: 40; }
    #qurbanku-app-root > main { margin-left: 240px; height: 100vh; display: flex; flex-direction: column; overflow: hidden; }
    #qurbanku-app-root > main > .flex-1 { overflow-y: auto; padding-bottom: 32px; }

    /* Sembunyikan footer sepenuhnya */
    .app-footer, #app-footer-bar { display: none !important; }

    /* Mobile */
    @media (max-width: 767px) {
      /* Sidebar slide-over (sembunyikan default) */
      #qurbanku-app-root > aside { width: 240px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
      #qurbanku-app-root > main { margin-left: 0; height: 100vh; }
      /* Ruang bawah untuk bottom nav */
      #qurbanku-app-root > main > .flex-1 { padding-bottom: 72px; }
      /* Sembunyikan jam & nama user di topbar */
      #header-clock-date, #header-clock-time, #header-user-display, #header-user-role { display: none !important; }
      /* Kompres topbar */
      header.sticky { padding: 10px 14px !important; }
      /* Tabel → sembunyikan, tampilkan card mobile */
      .mobile-hide { display: none !important; }
      .mobile-cards { display: flex !important; flex-direction: column; gap: 10px; }
      /* Pagination lebih compact */
      #deposit-pagination-controls button { padding: 6px 10px; }
    }
    @media (min-width: 768px) {
      #sidebar-backdrop { display: none !important; }
      #app-sidebar { transform: none !important; }
      .mobile-cards { display: none !important; }
    }

    /* Bottom nav (mobile only) */
    #mobile-bottom-nav {
      display: none;
      position: fixed;
      bottom: 0; left: 0; right: 0;
      background: #064e3b;
      border-top: 1px solid #065f46;
      z-index: 50;
      height: 60px;
      padding: 0 4px;
    }
    @media (max-width: 767px) {
      #mobile-bottom-nav { display: grid; }
    }
    #mobile-bottom-nav a {
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      gap: 2px; color: #6ee7b7; font-size: 9px; font-weight: 600;
      text-decoration: none; padding: 4px 2px; border-radius: 8px;
      transition: color .15s;
    }
    #mobile-bottom-nav a.active { color: #fcd34d; }
    #mobile-bottom-nav a i { font-size: 16px; }

    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    .role-shohibul .admin-only { display: none !important; }
    footer:not(#mobile-bottom-nav) { display: none !important; }

    /* Mobile card item */
    .mob-card { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px 16px; }
    .mob-card-row { display:flex; justify-content:space-between; align-items:center; margin-bottom:4px; font-size:12px; }
    .mob-card-label { color:#94a3b8; font-weight:600; font-size:10px; text-transform:uppercase; letter-spacing:.04em; }
    .mob-card-val { color:#1e293b; font-weight:600; }
    .mob-card-actions { display:flex; gap:8px; margin-top:10px; }
    .mob-card-actions button { flex:1; padding:7px; font-size:11px; font-weight:700; border-radius:10px; border:none; cursor:pointer; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen" data-page="<?= htmlspecialchars($page ?? '') ?>">
<div class="flex flex-col min-h-screen text-sm" id="qurbanku-app-root">
