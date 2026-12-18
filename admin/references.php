<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$references = db()->query(
    'SELECT id, name, sort_order FROM client_references ORDER BY sort_order ASC, name ASC'
)->fetchAll();

$pageTitle = 'Bize Güvenen Kurumlar';
$activeNav = 'references';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1>Bize Güvenen Kurumlar</h1>
  <a href="reference-form.php" class="btn-primary">+ Yeni Kurum</a>
</div>

<p class="hint hint-block">
  Sitedeki "Bize güvenen kurumlar" bölümünde bu sırayla (küçük sıra numarası
  önce) etiket olarak gösterilir. Logo gerekmez, sadece kurum adı yeterlidir.
</p>

<?php if (empty($references)): ?>
  <div class="empty-state">Henüz hiç kurum eklenmemiş.</div>
<?php else: ?>
<table class="data-table">
  <thead>
    <tr><th>Kurum Adı</th><th>Sıra</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($references as $r): ?>
      <tr>
        <td><?= h($r['name']) ?></td>
        <td><?= (int) $r['sort_order'] ?></td>
        <td class="actions-cell">
          <a href="reference-form.php?id=<?= (int) $r['id'] ?>" class="btn-small">Düzenle</a>
          <form method="post" action="reference-delete.php" onsubmit="return confirm('Bu kurumu silmek istediğine emin misin?');">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
            <button type="submit" class="btn-small btn-danger">Sil</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
