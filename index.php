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
<html lang="id" class="h-full overflow-hidden">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"/>
  <link rel="icon" type="image/svg+xml" href="assets/favicon.svg"/>
  <title>QurbanKu - Sistem Manajemen Tabungan Qurban</title>
  <script src="assets/css/tailwind.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
  <script src="https://unpkg.com/lucide@latest"></script>
  <script>window.lucide || document.write('<script src="assets/js/vendor/lucide.js"><\/script>')</script>
  <style>
    * { -webkit-tap-highlight-color: transparent; box-sizing: border-box; }
    html, body {
      height: 100%;
      height: 100dvh;
      max-height: 100vh;
      max-height: 100dvh;
      margin: 0;
      padding: 0;
      overflow: hidden !important;
      font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: #022c22;
    }

    /* Islamic Geometric Pattern Background */
    .islamic-bg {
      background-color: #022c22;
      background-image: 
        radial-gradient(circle at 50% 15%, rgba(16, 185, 129, 0.22) 0%, transparent 60%),
        url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%2310b981' fill-opacity='0.08' fill-rule='evenodd'%3E%3Cpath d='M30 0l7.07 7.07h10l-2.93 10L51.21 24.14l-7.07 7.07v10l-10-2.93L27.07 51.21l-7.07-7.07h-10l2.93-10L5.79 27.07l7.07-7.07v-10l10 2.93L29.93 0h.14zm0 6.83L24.14 12.62l-8.19-2.4 2.4 8.19L12.62 24.14l5.73 5.79-2.4 8.19 8.19-2.4L30 41.52l5.79-5.8 8.19 2.4-2.4-8.19 5.73-5.79-5.73-5.79 2.4-8.19-8.19 2.4L30 6.83z'/%3E%3Ccircle cx='30' cy='30' r='5'/%3E%3C/g%3E%3C/svg%3E");
    }

    /* Header gradien hijau tua islami (selalu hijau tua baik mobile maupun desktop) */
    .header-islamic-emerald {
      background: linear-gradient(180deg, #022c22 0%, #064e3b 100%);
      position: relative;
    }

    /* Mobile First (< 1024px): Layar penuh tanpa box */
    @media (max-width: 1023px) {
      .login-container {
        height: 100%;
        height: 100dvh;
        max-height: 100dvh;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: transparent;
        overflow: hidden;
      }
      .login-header-area {
        padding: 24px 20px 18px 20px;
        text-align: center;
        flex-shrink: 0;
      }
      .login-sheet {
        background: #ffffff;
        border-top-left-radius: 32px;
        border-top-right-radius: 32px;
        padding: 24px 22px 18px 22px;
        box-shadow: 0 -8px 30px rgba(0, 0, 0, 0.25);
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
      }
    }

    /* Desktop View (>= 1024px): Card Modern dengan Header Hijau Islami */
    @media (min-width: 1024px) {
      body {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
      }
      .login-container {
        width: 100%;
        max-width: 420px;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
        border: 1px solid rgba(16, 185, 129, 0.2);
        display: flex;
        flex-direction: column;
        background: #ffffff;
      }
      .login-header-area {
        background: linear-gradient(180deg, #022c22 0%, #064e3b 100%);
        padding: 28px 24px 22px 24px;
        text-align: center;
        position: relative;
      }
      .login-sheet {
        background: #ffffff;
        padding: 24px 26px 20px 26px;
        border-top-left-radius: 28px;
        border-top-right-radius: 28px;
        margin-top: -12px;
        position: relative;
        z-index: 10;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
      }
    }
  </style>
</head>
<body class="islamic-bg antialiased text-slate-800 h-full overflow-hidden">

<div class="login-container">

  <!-- ============================================== -->
  <!-- HEADER AREA (ISLAMI & TEKS KONTRAS JELAS)      -->
  <!-- ============================================== -->
  <div class="login-header-area text-white">
    <!-- Floating Badge Qurban -->
    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-800/80 border border-emerald-400/30 text-emerald-200 text-[10px] font-bold uppercase tracking-wider backdrop-blur-md mb-2 shadow-xs">
      <i class="fa-solid fa-moon text-amber-300 text-[11px]"></i>
      <span>Tabungan Qurban</span>
    </div>

    <!-- Ka'bah Icon with Glowing Ring -->
    <div class="relative w-14 h-14 mx-auto mb-2 flex items-center justify-center">
      <div class="absolute inset-0 rounded-2xl bg-amber-400/20 blur-md animate-pulse"></div>
      <div class="relative w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-800 to-emerald-950 border border-emerald-400/40 flex items-center justify-center text-amber-300 shadow-lg backdrop-blur-md">
        <i class="fa-solid fa-kaaba text-2xl drop-shadow-sm"></i>
      </div>
    </div>

    <!-- Title & Subtitle (Pasti Putih & Kuning Emas di atas Background Hijau) -->
    <h1 class="text-2xl font-black tracking-tight text-white leading-tight drop-shadow-sm">
      Qurban<span class="text-amber-400">Ku</span>
    </h1>
    <p class="text-xs text-emerald-200 font-semibold mt-1">
      Keluarga Besar <span class="text-amber-300 font-bold">H. Dimyati</span>
    </p>
    <p class="text-[10px] text-emerald-300/70 mt-0.5 font-medium tracking-wide">
      Ibadah Qurban Mudah, Berkah & Terencana
    </p>
  </div>

  <!-- ============================================== -->
  <!-- LOGIN SHEET (DESAIN MOBILE APP BERSIH)         -->
  <!-- ============================================== -->
  <div class="login-sheet">
    <div>
      <div class="mb-3">
        <h2 class="text-base font-extrabold text-slate-900 leading-tight">Selamat Datang</h2>
        <p class="text-[11px] text-slate-400 mt-0.5">Masuk untuk melihat atau mencatat tabungan</p>
      </div>

      <form class="space-y-3" method="post" action="index.php">
        <!-- Input No WA / Nama / Username -->
        <div>
          <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">
            No. WhatsApp / Nama / Username
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-emerald-600">
              <i class="fa-solid fa-mobile-screen text-xs"></i>
            </span>
            <input 
              class="w-full pl-10 pr-3.5 py-2.5 text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-200/90 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 focus:bg-white transition" 
              name="username" 
              required 
              type="text" 
              placeholder="No. WA (08...) atau Nama Anda / admin"
              autocomplete="username"
            />
          </div>
          <p class="text-[9px] text-slate-400 mt-1 flex items-center gap-1">
            <i class="fa-brands fa-whatsapp text-emerald-600"></i> Shohibul bisa login dengan nomor WhatsApp atau Nama
          </p>
        </div>

        <!-- Input PIN -->
        <div>
          <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">
            Kode PIN
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-emerald-600">
              <i class="fa-solid fa-lock text-xs"></i>
            </span>
            <input 
              class="w-full pl-10 pr-10 py-2.5 text-xs font-bold text-slate-800 bg-slate-50 border border-slate-200/90 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 focus:bg-white tracking-widest transition" 
              name="pin" 
              required 
              type="password" 
              id="login-pin" 
              placeholder="••••"
              autocomplete="current-password"
            />
            <button 
              class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition" 
              onclick="togglePass('login-pin')" 
              type="button"
            >
              <i class="fa-solid fa-eye text-xs" id="eye-icon-login-pin"></i>
            </button>
          </div>
        </div>

        <!-- Submit Button Mobile App Style -->
        <button 
          class="w-full mt-2 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-xs rounded-xl shadow-md shadow-emerald-700/20 active:scale-[0.98] transition flex items-center justify-center gap-2" 
          type="submit"
        >
          <span>Masuk Aplikasi</span>
          <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>
      </form>
    </div>

    <!-- Bottom Help Footer -->
    <div class="pt-3 border-t border-slate-100 text-center shrink-0">
      <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-100 text-[10px] text-slate-500 font-medium">
        <i class="fa-solid fa-circle-question text-emerald-600 text-[11px]"></i>
        <span>Lupa PIN? Hubungi Pengurus Tabungan</span>
      </div>
      <p class="text-[9px] text-slate-400 mt-1 font-medium">
        &copy; <?= date('Y') ?> QurbanKu &bull; Manajemen Tabungan Qurban
      </p>
    </div>
  </div>

</div>

<script>
function togglePass(id) {
  var input = document.getElementById(id);
  var icon = document.getElementById("eye-icon-" + id);
  if (input.type === "password") { 
    input.type = "text"; 
    icon.className = "fa-solid fa-eye-slash text-xs"; 
  } else { 
    input.type = "password"; 
    icon.className = "fa-solid fa-eye text-xs"; 
  }
}

document.addEventListener("DOMContentLoaded", function() {
  if (window.lucide) lucide.createIcons();
  <?php if ($error): ?>
  (function(){
    var c = document.getElementById('toast-container');
    if (!c) {
      c = document.createElement('div');
      c.id = 'toast-container';
      c.style.cssText = 'position:fixed;top:16px;left:16px;right:16px;z-index:2147483647;display:flex;flex-direction:column;align-items:center;pointer-events:none;';
      document.body.appendChild(c);
    }
    var t = document.createElement('div');
    t.style.cssText = 'pointer-events:auto;color:#fff;font:600 12px/1.4 system-ui,sans-serif;background:linear-gradient(135deg,#dc2626,#ef4444);padding:10px 14px;border-radius:14px;box-shadow:0 8px 24px rgba(0,0,0,.25);max-width:360px;width:100%;display:flex;align-items:center;gap:10px;animation:slideDown .35s ease-out;';
    t.innerHTML = '<span style="font-weight:800;width:20px;height:20px;flex-shrink:0;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:11px;"><i class="fa-solid fa-xmark"></i></span><span><?= addslashes(htmlspecialchars($error)) ?></span>';
    c.appendChild(t);
    setTimeout(function(){
      t.style.opacity = '0';
      t.style.transition = 'opacity .3s ease';
      setTimeout(function(){ t.remove(); }, 300);
    }, 4000);
  })();
  <?php endif; ?>

  <?php if ($success): ?>
  (function(){
    var c = document.getElementById('toast-container');
    if (!c) {
      c = document.createElement('div');
      c.id = 'toast-container';
      c.style.cssText = 'position:fixed;top:16px;left:16px;right:16px;z-index:2147483647;display:flex;flex-direction:column;align-items:center;pointer-events:none;';
      document.body.appendChild(c);
    }
    var t = document.createElement('div');
    t.style.cssText = 'pointer-events:auto;color:#fff;font:600 12px/1.4 system-ui,sans-serif;background:linear-gradient(135deg,#059669,#10b981);padding:10px 14px;border-radius:14px;box-shadow:0 8px 24px rgba(0,0,0,.25);max-width:360px;width:100%;display:flex;align-items:center;gap:10px;animation:slideDown .35s ease-out;';
    t.innerHTML = '<span style="font-weight:800;width:20px;height:20px;flex-shrink:0;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:11px;"><i class="fa-solid fa-check"></i></span><span><?= addslashes(htmlspecialchars($success)) ?></span>';
    c.appendChild(t);
    setTimeout(function(){
      t.style.opacity = '0';
      t.style.transition = 'opacity .3s ease';
      setTimeout(function(){ t.remove(); }, 300);
    }, 4000);
  })();
  <?php endif; ?>
});
</script>
</body>
</html>
