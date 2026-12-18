<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$solutions = db()->query(
    'SELECT id, title, short_desc, image, sort_order, status FROM solutions ORDER BY sort_order ASC, title ASC'
)->fetchAll();

$pageTitle = 'Çözümlerimiz';
$activeNav = 'solutions';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1>Çözümlerimiz</h1>
  <a href="solution-form.php" class="btn-primary">+ Yeni Çözüm</a>
</div>

<p class="hint hint-block">
  Sitedeki "Çözümlerimiz" bölümünde bu sırayla gösterilir (küçük sıra numarası
  önce gelir). Sadece <strong>Yayında</strong> durumundaki çözümler sitede
  görünür; hiç çözüm yayında değilse veya admin panelinde henüz hiç çözüm
  eklenmemişse, site sabit (varsayılan) içerikle çalışmaya devam eder — site
  asla boşalmaz.
</p>

<?php if (empty($solutions)): ?>
  <div class="empty-state">Henüz hiç çözüm eklenmemiş. "Yeni Çözüm" ile başlayabilirsin.</div>
<?php else: ?>
<table class="data-table">
  <thead>
    <tr><th></th><th>Başlık</th><th>Kısa Açıklama</th><th>Sıra</th><th>Durum</th><th></th></tr>
  </thead>
  <tbody>
    <?php foreach ($solutions as $s): ?>
      <tr>
        <td class="thumb-cell">
          <?php if ($s['image']): ?>
            <img src="<?= h(UPLOAD_BASE_URL . 'solutions/' . $s['image']) ?>" alt="" class="thumb">
          <?php else: ?>
            <div class="thumb thumb-empty"></div>
          <?php endif; ?>
        </td>
        <td><?= h($s['title']) ?></td>
        <td><?= h(mb_strimwidth((string) $s['short_desc'], 0, 80, '…')) ?></td>
        <td><?= (int) $s['sort_order'] ?></td>
        <td>
          <span class="badge badge-<?= $s['status'] === 'published' ? 'success' : 'muted' ?>">
            <?= $s['status'] === 'published' ? 'Yayında' : 'Taslak' ?>
          </span>
        </td>
        <td class="actions-cell">
          <a href="solution-form.php?id=<?= (int) $s['id'] ?>" class="btn-small">Düzenle</a>
          <form method="post" action="solution-delete.php" onsubmit="return confirm('Bu çözümü silmek istediğine emin misin?');">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
            <button type="submit" class="btn-small btn-danger">Sil</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
