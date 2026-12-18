<?php
/**
 * TEK SEFERLİK KURULUM
 * Bu dosyayı çalıştırdıktan ve ilk admin hesabını oluşturduktan sonra
 * SUNUCUDAN SİL. Başkasının bu sayfaya erişip yeni bir admin hesabı
 * açmasını önlemek için bu adım kritik.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

$errors = [];
$success = false;

// Tabloları oluştur (varsa dokunmaz)
try {
    $pdo = db();
    $pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));
} catch (Throwable $e) {
    $errors[] = 'Tablolar oluşturulurken hata: ' . $e->getMessage();
}

// Zaten bir admin varsa kuruluma izin verme (güvenlik)
$adminCount = 0;
if (empty($errors)) {
    try {
        $adminCount = (int) db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();
    } catch (Throwable $e) {
        $errors[] = 'Kontrol sırasında hata: ' . $e->getMessage();
    }
}

if ($adminCount > 0) {
    $errors[] = 'Zaten kayıtlı bir admin hesabı var. Güvenlik nedeniyle bu sayfa artık yeni hesap oluşturamaz. Yeni kullanıcı eklemek için giriş yaptıktan sonra "Kullanıcılar" sayfasını kullan, ve bu install.php dosyasını sunucudan sil.';
}

if (empty($errors) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $password2 = (string) ($_POST['password2'] ?? '');

    if (request_has_injection(['full_name' => $fullName, 'email' => $email])) {
        $errors[] = 'Girdiğiniz bilgilerde izin verilmeyen karakterler/kod tespit edildi. Lütfen sadece normal metin girin.';
    }

    if ($fullName === '' || mb_strlen($fullName) > 100) {
        $errors[] = 'Ad soyad geçersiz.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Geçerli bir e-posta adresi girin.';
    }
    if (mb_strlen($password) < 8) {
        $errors[] = 'Şifre en az 8 karakter olmalı.';
    }
    if ($password !== $password2) {
        $errors[] = 'Şifreler eşleşmiyor.';
    }

    if (empty($errors)) {
        $stmt = db()->prepare(
            'INSERT INTO admin_users (full_name, email, password_hash) VALUES (:name, :email, :hash)'
        );
        $stmt->execute([
            'name'  => $fullName,
            'email' => mb_strtolower($email),
            'hash'  => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Kurulum — <?= h(SITE_NAME) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="auth-page">
  <div class="auth-card">
    <h1>İlk Kurulum</h1>

    <?php if ($success): ?>
      <div class="alert alert-success">
        Admin hesabı oluşturuldu. Artık <a href="login.php">giriş sayfasından</a> giriş yapabilirsin.
        <strong>Şimdi bu install.php dosyasını sunucudan sil.</strong>
      </div>
    <?php else: ?>
      <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= h($err) ?></div>
      <?php endforeach; ?>

      <?php if ($adminCount === 0): ?>
      <form method="post" novalidate>
        <label>Ad Soyad
          <input type="text" name="full_name" required maxlength="100" value="<?= h($_POST['full_name'] ?? '') ?>">
        </label>
        <label>E-posta
          <input type="email" name="email" required maxlength="190" value="<?= h($_POST['email'] ?? '') ?>">
        </label>
        <label>Şifre
          <input type="password" name="password" required minlength="8">
        </label>
        <label>Şifre (tekrar)
          <input type="password" name="password2" required minlength="8">
        </label>
        <button type="submit" class="btn-primary">Admin Hesabı Oluştur</button>
      </form>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>
