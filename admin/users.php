<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    require_csrf();

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = mb_strtolower(trim($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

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

    if (empty($errors)) {
        $check = db()->prepare('SELECT COUNT(*) FROM admin_users WHERE email = :email');
        $check->execute(['email' => $email]);
        if ((int) $check->fetchColumn() > 0) {
            $errors[] = 'Bu e-posta ile zaten bir hesap var.';
        } else {
            db()->prepare('INSERT INTO admin_users (full_name, email, password_hash) VALUES (:name, :email, :hash)')
                ->execute([
                    'name'  => $fullName,
                    'email' => $email,
                    'hash'  => password_hash($password, PASSWORD_DEFAULT),
                ]);
            set_flash('success', 'Yeni kullanıcı eklendi.');
            header('Location: users.php');
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_csrf();
    $deleteId = (int) ($_POST['id'] ?? 0);
    $me = current_user();

    $totalUsers = (int) db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn();

    if ($deleteId === $me['id']) {
        set_flash('error', 'Kendi hesabını silemezsin.');
    } elseif ($totalUsers <= 1) {
        set_flash('error', 'Son kalan admin hesabı silinemez.');
    } else {
        db()->prepare('DELETE FROM admin_users WHERE id = :id')->execute(['id' => $deleteId]);
        set_flash('success', 'Kullanıcı silindi.');
    }
    header('Location: users.php');
    exit;
}

$users = db()->query('SELECT id, full_name, email, created_at, last_login_at FROM admin_users ORDER BY created_at ASC')->fetchAll();

$pageTitle = 'Kullanıcılar';
$activeNav = 'users';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1>Kullanıcılar</h1>
</div>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= h($err) ?></div>
<?php endforeach; ?>

<table class="data-table">
  <thead>
    <tr><th>Ad Soyad</th><th>E-posta</th><th>Kayıt Tarihi</th><th>Son Giriş</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= h($u['full_name']) ?></td>
        <td><?= h($u['email']) ?></td>
        <td><?= h(date('d.m.Y', strtotime($u['created_at']))) ?></td>
        <td><?= $u['last_login_at'] ? h(date('d.m.Y H:i', strtotime($u['last_login_at']))) : '—' ?></td>
        <td class="actions-cell">
          <?php if ((int) $u['id'] !== (int) current_user()['id']): ?>
          <form method="post" onsubmit="return confirm('Bu kullanıcıyı silmek istediğine emin misin?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <button type="submit" class="btn-small btn-danger">Sil</button>
          </form>
          <?php else: ?>
            <span class="hint">(sen)</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<h2 class="section-subtitle">Yeni Kullanıcı Ekle</h2>
<form method="post" class="form-card">
  <?= csrf_field() ?>
  <input type="hidden" name="action" value="add">
  <label>Ad Soyad
    <input type="text" name="full_name" required maxlength="100">
  </label>
  <label>E-posta <span class="hint">(şirket e-postası)</span>
    <input type="email" name="email" required maxlength="190">
  </label>
  <label>Geçici Şifre <span class="hint">(en az 8 karakter — kullanıcı ilk girişten sonra değiştirebilir)</span>
    <input type="password" name="password" required minlength="8">
  </label>
  <button type="submit" class="btn-primary">Kullanıcı Ekle</button>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
