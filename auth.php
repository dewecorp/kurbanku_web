<?php
require_once __DIR__ . '/config.php';

$identifier = trim($_POST['username'] ?? '');
$pin        = trim($_POST['pin'] ?? '');

// Deteksi base path subfolder (misal /qurbanku_web)
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$basePath  = $scriptDir === '' ? '' : $scriptDir;

if (empty($identifier) || empty($pin)) {
    $_SESSION['login_error'] = 'No. WhatsApp/Nama dan PIN harus diisi.';
    header("Location: $basePath/index.php");
    exit;
}

$pdo = getDB();

// 1. Cek tabel users (admin atau user terdaftar)
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$identifier]);
$user = $stmt->fetch();

if ($user && (password_verify($pin, $user['password']) || $pin === $user['password'])) {
    if ($pin === $user['password']) {
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")
            ->execute([password_hash($pin, PASSWORD_BCRYPT), $user['id']]);
    }

    $role = $user['role'];

    if ($role === 'admin') {
        $_SESSION['user'] = [
            'role' => 'admin',
            'data' => ['id' => $user['id'], 'nama' => $user['nama']]
        ];
        $_SESSION['login_success'] = 'Login berhasil. Selamat datang, ' . $user['nama'] . '!';
        header("Location: $basePath/admin/dashboard.php");
        exit;
    }

    if ($role === 'shohibul') {
        $stmtA = $pdo->prepare("SELECT * FROM anggota WHERE id = ? OR nama = ? LIMIT 1");
        $stmtA->execute([$identifier, $user['nama']]);
        $anggota = $stmtA->fetch();

        $_SESSION['user'] = [
            'role' => 'shohibul',
            'data' => [
                'id'             => $anggota['id'] ?? $identifier,
                'nama'           => $user['nama'],
                'kelompok_id'    => $anggota['kelompok_id'] ?? '',
                'target_saving'  => (int)($anggota['target_tabungan'] ?? 0)
            ]
        ];
        $_SESSION['login_success'] = 'Login berhasil. Selamat datang, ' . $user['nama'] . '!';
        header("Location: $basePath/anggota/dashboard.php");
        exit;
    }
}

// 2. Cek tabel anggota (Shohibul)
// Dukung: No. WhatsApp (berbagai format), ID anggota, atau Nama (lengkap maupun kata depan)
$digitsOnly = preg_replace('/[^\d]/', '', $identifier);
$waVariations = [];
if (!empty($digitsOnly)) {
    $waVariations[] = $digitsOnly;
    if (strpos($digitsOnly, '62') === 0) {
        $waVariations[] = '0' . substr($digitsOnly, 2);
    } elseif (strpos($digitsOnly, '0') === 0) {
        $waVariations[] = '62' . substr($digitsOnly, 1);
    }
}

// Ambil semua kandidat anggota yang cocok
$candidates = [];

// A. Berdasarkan WhatsApp
if (!empty($waVariations)) {
    $placeholders = implode(',', array_fill(0, count($waVariations), '?'));
    $stmtWa = $pdo->prepare("SELECT * FROM anggota WHERE REPLACE(REPLACE(REPLACE(whatsapp, ' ', ''), '-', ''), '+', '') IN ($placeholders)");
    $stmtWa->execute($waVariations);
    $candidates = array_merge($candidates, $stmtWa->fetchAll());
}

// B. Berdasarkan ID atau Nama Lengkap
if (empty($candidates)) {
    $stmtExact = $pdo->prepare("SELECT * FROM anggota WHERE id = ? OR LOWER(TRIM(nama)) = LOWER(TRIM(?))");
    $stmtExact->execute([$identifier, $identifier]);
    $candidates = array_merge($candidates, $stmtExact->fetchAll());
}

// C. Berdasarkan Nama Depan / Potongan Nama (LIKE)
if (empty($candidates) && strlen($identifier) >= 3) {
    $stmtLike = $pdo->prepare("SELECT * FROM anggota WHERE nama LIKE ?");
    $stmtLike->execute(['%' . $identifier . '%']);
    $candidates = array_merge($candidates, $stmtLike->fetchAll());
}

// Verifikasi PIN pada kandidat
foreach ($candidates as $cand) {
    $candPin = trim((string)($cand['pin'] ?? '1234'));
    if ($candPin === '' || $candPin === $pin || (strlen($candPin) > 20 && password_verify($pin, $candPin))) {
        $_SESSION['user'] = [
            'role' => 'shohibul',
            'data' => [
                'id'             => $cand['id'],
                'nama'           => $cand['nama'],
                'kelompok_id'    => $cand['kelompok_id'] ?? '',
                'target_saving'  => (int)($cand['target_tabungan'] ?? 0)
            ]
        ];
        $_SESSION['login_success'] = 'Login berhasil. Selamat datang, ' . $cand['nama'] . '!';
        header("Location: $basePath/anggota/dashboard.php");
        exit;
    }
}

$_SESSION['login_error'] = 'No. WhatsApp/Nama atau PIN tidak cocok.';
header("Location: $basePath/index.php");
exit;
