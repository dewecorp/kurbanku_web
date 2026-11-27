<?php
require_once __DIR__ . '/config.php';

$username = trim($_POST['username'] ?? '');
$pin      = trim($_POST['pin'] ?? '');

if (empty($username) || empty($pin)) {
    $_SESSION['login_error'] = 'Username dan PIN harus diisi.';
    header('Location: /');
    exit;
}

$pdo = getDB();

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && (password_verify($pin, $user['password']) || $pin === $user['password'])) {
    // Upgrade plain-text password to hash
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
        $_SESSION['login_success'] = 'Login berhasil.';
        header('Location: /admin/dashboard');
        exit;
    }

    if ($role === 'shohibul') {
        $stmtA = $pdo->prepare("SELECT * FROM anggota WHERE id = ? LIMIT 1");
        $stmtA->execute([$username]);
        $anggota = $stmtA->fetch();

        $_SESSION['user'] = [
            'role' => 'shohibul',
            'data' => [
                'id'             => $username,
                'nama'           => $user['nama'],
                'kelompok_id'    => $anggota['kelompok_id'] ?? '',
                'target_saving'  => (int)($anggota['target_tabungan'] ?? 0)
            ]
        ];
        $_SESSION['login_success'] = 'Login berhasil.';
        header('Location: /anggota/dashboard');
        exit;
    }
}

$_SESSION['login_error'] = 'Username atau PIN salah.';
header('Location: /');
exit;
