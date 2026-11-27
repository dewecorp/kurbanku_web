<?php
require_once __DIR__ . '/config.php';

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
$success = $_SESSION['login_success'] ?? null;
unset($_SESSION['login_success']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/auth.php';
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
  <link rel="icon" type="image/svg+xml" href="assets/favicon.svg"/>
  <title>QurbanKu - Sistem Manajemen Tabungan Qurban</title>
  <script src="assets/css/tailwind.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
  <link href="assets/fontawesome/css/all.min.css" rel="stylesheet"/>
  <script src="assets/js/vendor/lucide.js"></script>
  <style>
    @keyframes slideDown{from{opacity:0;transform:translateY(-12px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}
    @keyframes slideUp{from{opacity:0;transform:translateY(20px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}
    .animate-in{animation:slideDown .35s ease-out}
  </style>
</head>
<body class="bg-slate-50 text-slate-800 h-screen overflow-hidden flex items-center justify-center p-4">
<div class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-slate-200/60 overflow-hidden">
  <div class="bg-gradient-to-br from-emerald-800 to-emerald-950 p-8 text-center text-white relative">
    <div class="flex items-center justify-center w-14 h-14 rounded-2xl bg-white/10 text-white shadow-lg mx-auto mb-3 backdrop-blur-md">
      <i class="fa-solid fa-kaaba text-2xl text-amber-300"></i>
    </div>
    <h2 class="text-2xl font-extrabold tracking-tight">Qurban<span class="text-amber-300">Ku</span></h2>
    <p class="text-xs text-emerald-200 font-semibold uppercase tracking-widest mt-1">Sistem Tabungan Qurban</p>
    <p class="text-sm text-amber-300 font-bold mt-1.5">Keluarga Besar H. Dimyati</p>
    <div class="absolute -bottom-1 left-0 right-0 h-4 bg-white rounded-t-3xl"></div>
  </div>
  <div class="p-8 pt-6">

    <form class="space-y-4" method="post" action="/">
      <div>
        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Username</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-user text-xs"></i></span>
          <input class="w-full pl-10 pr-4 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/10 focus:border-emerald-500 bg-white" name="username" required type="text" autocomplete="username"/>
        </div>
      </div>
      <div>
        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">PIN</label>
        <div class="relative">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"><i class="fa-solid fa-lock text-xs"></i></span>
          <input class="w-full pl-10 pr-10 py-2.5 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/10 focus:border-emerald-500 bg-white" name="pin" required type="password" id="login-pin" autocomplete="current-password"/>
          <button class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-650" onclick="togglePass('login-pin')" type="button"><i class="fa-solid fa-eye text-xs" id="eye-icon-login-pin"></i></button>
        </div>
      </div>
      <button class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-500/10 transition flex items-center justify-center gap-2" type="submit">
        <span>Masuk</span> <i class="w-4 h-4" data-lucide="arrow-right"></i>
      </button>
    </form>

    <div class="mt-6 pt-4 border-t border-slate-100 text-center">
      <p class="text-[10px] text-slate-400 font-medium leading-relaxed">
        Jika belum terdaftar atau lupa PIN, silakan hubungi Pengurus untuk pendaftaran data akun Anda.
      </p>
    </div>
  </div>
</div>

<script>
function togglePass(id) {
  var input = document.getElementById(id);
  var icon = document.getElementById("eye-icon-" + id);
  if (input.type === "password") { input.type = "text"; icon.className = "fa-solid fa-eye-slash text-xs"; }
  else { input.type = "password"; icon.className = "fa-solid fa-eye text-xs"; }
}

document.addEventListener("DOMContentLoaded", function() {
  if (window.lucide) lucide.createIcons();
  <?php if ($error): ?>
  (function(){var c=document.getElementById('toast-container');if(!c){c=document.createElement('div');c.id='toast-container';c.style.cssText='position:fixed;top:20px;right:20px;z-index:2147483647;display:flex;flex-direction:column;gap:8px;pointer-events:none;';document.body.appendChild(c)}var t=document.createElement('div');t.style.cssText='pointer-events:auto;color:#fff;font:600 13px/1.4 system-ui,sans-serif;background:linear-gradient(135deg,#dc2626,#ef4444);padding:12px 16px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.28);max-width:320px;display:flex;align-items:center;gap:10px;animation:slideUp .35s ease-out;';t.innerHTML='<span style="font-weight:800;width:20px;height:20px;flex-shrink:0;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;font-size:12px;">\u2715</span><span><?= json_encode($error) ?></span>';c.appendChild(t);setTimeout(function(){t.style.opacity='0';setTimeout(function(){t.remove()},300)},4000)})();
  <?php endif; ?>
  <?php if ($success): ?>
  (function(){var c=document.getElementById('toast-container');if(!c){c=document.createElement('div');c.id='toast-container';c.style.cssText='position:fixed;top:20px;right:20px;z-index:2147483647;display:flex;flex-direction:column;gap:8px;pointer-events:none;';document.body.appendChild(c)}var t=document.createElement('div');t.style.cssText='pointer-events:auto;color:#fff;font:600 13px/1.4 system-ui,sans-serif;background:linear-gradient(135deg,#059669,#10b981);padding:12px 16px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.28);max-width:320px;display:flex;align-items:center;gap:10px;animation:slideUp .35s ease-out;';t.innerHTML='<span style="font-weight:800;width:20px;height:20px;flex-shrink:0;border-radius:50%;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;font-size:12px;">\u2713</span><span><?= json_encode($success) ?></span>';c.appendChild(t);setTimeout(function(){t.style.opacity='0';setTimeout(function(){t.remove()},300)},4000)})();
  <?php endif; ?>
});
</script>
</body>
</html>
