<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$partners = db()->query(
    'SELECT id, name, logo, sort_order FROM partners ORDER BY sort_order ASC, name ASC'
)->fetchAll();

$pageTitle = 'Ortak Markalar';
$activeNav = 'partners';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1>Ortak Markalar</h1>
  <a href="partner-form.php" class="btn-primary">+ Yeni Marka</a>
</div>

<p class="hint hint-block">
  Sitedeki "Global markalarla çözüm ortaklığı" bölümünde bu sırayla gösterilir
  (küçük sıra numarası önce gelir). Aynı sıra numarasına sahip markalar isme
  göre sıralanır.
</p>

<?php if (empty($partners)): ?>
  <div class="empty-state">Henüz hiç marka eklenmemiş.</div>
<?php else: ?>
<table class="data-table">
  <thead>
    <tr><th></th><th>Marka Adı</th><th>Sıra</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($partners as $p): ?>
      <tr>
        <td class="thumb-cell">
          <img src="<?= h(UPLOAD_BASE_URL . 'partners/' . $p['logo']) ?>" alt="" class="thumb thumb-logo">
        </td>
        <td><?= h($p['name']) ?></td>
        <td><?= (int) $p['sort_order'] ?></td>
        <td class="actions-cell">
          <a href="partner-form.php?id=<?= (int) $p['id'] ?>" class="btn-small">Düzenle</a>
          <form method="post" action="partner-delete.php" onsubmit="return confirm('Bu markayı silmek istediğine emin misin?');">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button type="submit" class="btn-small btn-danger">Sil</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
