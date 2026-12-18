<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

if (current_user()) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $email    = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (request_has_injection(['email' => $email])) {
        // Genel bir hata mesajı — saldırgana hangi desenin yakalandığını
        // asla söylemiyoruz. Detay zaten error_log'a düşüyor.
        $error = 'E-posta veya şifre hatalı.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'E-posta veya şifre hatalı.';
    } elseif (is_locked_out($email)) {
        $error = 'Çok fazla başarısız deneme yapıldı. Lütfen ' . LOGIN_LOCKOUT_MINUTES . ' dakika sonra tekrar deneyin.';
    } else {
        $stmt = db()->prepare('SELECT * FROM admin_users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            record_login_attempt($email, true);
            session_regenerate_id(true);
            $_SESSION['admin_user'] = [
                'id'        => $user['id'],
                'full_name' => $user['full_name'],
                'email'     => $user['email'],
            ];
            db()->prepare('UPDATE admin_users SET last_login_at = :now WHERE id = :id')
                ->execute(['now' => date('Y-m-d H:i:s'), 'id' => $user['id']]);
            header('Location: index.php');
            exit;
        }

        record_login_attempt($email, false);
        $error = 'E-posta veya şifre hatalı.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Giriş — <?= h(SITE_NAME) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="auth-page">
  <div class="auth-card">
    <img src="../images/dukasim-logo2.png" alt="Dukasim" class="auth-logo">
    <h1>Admin Girişi</h1>
    <p class="auth-sub">Sadece yetkili ekip üyeleri erişebilir.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>
      <label>E-posta
        <input type="email" name="email" required autofocus autocomplete="username" value="<?= h($_POST['email'] ?? '') ?>">
      </label>
      <label>Şifre
        <input type="password" name="password" required autocomplete="current-password">
      </label>
      <button type="submit" class="btn-primary">Giriş Yap</button>
    </form>
  </div>
</body>
</html>
