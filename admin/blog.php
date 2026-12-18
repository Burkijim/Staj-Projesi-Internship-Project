<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$posts = db()->query(
    'SELECT b.id, b.title, b.slug, b.tag, b.status, b.published_at, b.cover_image, b.video, u.full_name AS author
     FROM blog_posts b
     LEFT JOIN admin_users u ON u.id = b.created_by
     ORDER BY b.created_at DESC'
)->fetchAll();

$pageTitle = 'Blog';
$activeNav = 'blog';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1>Blog Yazıları</h1>
  <a href="blog-form.php" class="btn-primary">+ Yeni Yazı</a>
</div>

<?php if (empty($posts)): ?>
  <div class="empty-state">Henüz hiç blog yazısı eklenmemiş.</div>
<?php else: ?>
<table class="data-table">
  <thead>
    <tr>
      <th></th>
      <th>Başlık</th>
      <th>Kategori</th>
      <th>Durum</th>
      <th>Yayın Tarihi</th>
      <th>Yazar</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($posts as $item): ?>
      <tr>
        <td class="thumb-cell">
          <?php if ($item['cover_image']): ?>
            <img src="<?= h(UPLOAD_BASE_URL . 'blog/' . $item['cover_image']) ?>" alt="" class="thumb">
          <?php else: ?>
            <div class="thumb thumb-empty"></div>
          <?php endif; ?>
        </td>
        <td><?= h($item['title']) ?> <?php if (!empty($item['video'])): ?><span class="badge badge-muted">Video</span><?php endif; ?></td>
        <td><?= h($item['tag'] ?? '—') ?></td>
        <td>
          <span class="badge badge-<?= $item['status'] === 'published' ? 'success' : 'muted' ?>">
            <?= $item['status'] === 'published' ? 'Yayında' : 'Taslak' ?>
          </span>
        </td>
        <td><?= $item['published_at'] ? h(date('d.m.Y H:i', strtotime($item['published_at']))) : '—' ?></td>
        <td><?= h($item['author'] ?? '—') ?></td>
        <td class="actions-cell">
          <a href="blog-form.php?id=<?= (int) $item['id'] ?>" class="btn-small">Düzenle</a>
          <form method="post" action="blog-delete.php" onsubmit="return confirm('Bu yazıyı silmek istediğine emin misin?');">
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
