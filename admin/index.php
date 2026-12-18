<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$news = db()->query(
    'SELECT n.id, n.title, n.slug, n.status, n.published_at, n.cover_image, u.full_name AS author
     FROM news n
     LEFT JOIN admin_users u ON u.id = n.created_by
     ORDER BY n.created_at DESC'
)->fetchAll();

$pageTitle = 'Haberler';
$activeNav = 'news';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1>Haberler</h1>
  <a href="news-form.php" class="btn-primary">+ Yeni Haber</a>
</div>

<?php if (empty($news)): ?>
  <div class="empty-state">Henüz hiç haber eklenmemiş. "Yeni Haber" ile başlayabilirsin.</div>
<?php else: ?>
<table class="data-table">
  <thead>
    <tr>
      <th></th>
      <th>Başlık</th>
      <th>Durum</th>
      <th>Yayın Tarihi</th>
      <th>Yazar</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($news as $item): ?>
      <tr>
        <td class="thumb-cell">
          <?php if ($item['cover_image']): ?>
            <img src="<?= h(UPLOAD_URL . $item['cover_image']) ?>" alt="" class="thumb">
          <?php else: ?>
            <div class="thumb thumb-empty"></div>
          <?php endif; ?>
        </td>
        <td><?= h($item['title']) ?></td>
        <td>
          <span class="badge badge-<?= $item['status'] === 'published' ? 'success' : 'muted' ?>">
            <?= $item['status'] === 'published' ? 'Yayında' : 'Taslak' ?>
          </span>
        </td>
        <td><?= $item['published_at'] ? h(date('d.m.Y H:i', strtotime($item['published_at']))) : '—' ?></td>
        <td><?= h($item['author'] ?? '—') ?></td>
        <td class="actions-cell">
          <a href="news-form.php?id=<?= (int) $item['id'] ?>" class="btn-small">Düzenle</a>
          <form method="post" action="news-delete.php" onsubmit="return confirm('Bu haberi silmek istediğine emin misin?');">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <button type="submit" class="btn-small btn-danger">Sil</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
