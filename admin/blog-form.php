<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : null);
$existing = null;
if ($id) {
    $stmt = db()->prepare('SELECT * FROM blog_posts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        set_flash('error', 'Yazı bulunamadı.');
        header('Location: blog.php');
        exit;
    }
}

$errors = [];
$values = [
    'title'        => $existing['title'] ?? '',
    'tag'          => $existing['tag'] ?? '',
    'excerpt'      => $existing['excerpt'] ?? '',
    'content'      => $existing['content'] ?? '',
    'read_time'    => $existing['read_time'] ?? '',
    'status'       => $existing['status'] ?? 'draft',
    'published_at' => $existing['published_at'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $values['title']     = trim($_POST['title'] ?? '');
    $values['tag']       = trim($_POST['tag'] ?? '');
    $values['excerpt']   = trim($_POST['excerpt'] ?? '');
    $values['content']   = trim($_POST['content'] ?? '');
    $values['read_time'] = trim($_POST['read_time'] ?? '');
    $values['status']    = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    $publishedInput      = trim($_POST['published_at'] ?? '');

    if (request_has_injection([
        'title'     => $values['title'],
        'tag'       => $values['tag'],
        'excerpt'   => $values['excerpt'],
        'content'   => $values['content'],
        'read_time' => $values['read_time'],
    ])) {
        $errors[] = 'Girdiğiniz bilgilerde izin verilmeyen karakterler/kod tespit edildi. Lütfen sadece normal metin girin.';
    }

    if ($values['title'] === '' || mb_strlen($values['title']) > 200) {
        $errors[] = 'Başlık gerekli ve 200 karakteri geçmemeli.';
    }
    if (mb_strlen($values['excerpt']) > 400) {
        $errors[] = 'Özet 400 karakteri geçmemeli.';
    }
    if ($values['content'] === '') {
        $errors[] = 'İçerik boş olamaz.';
    }

    $publishedAt = null;
    if ($publishedInput !== '') {
        $ts = strtotime($publishedInput);
        if ($ts === false) {
            $errors[] = 'Yayın tarihi geçersiz.';
        } else {
            $publishedAt = date('Y-m-d H:i:s', $ts);
        }
    } elseif ($values['status'] === 'published') {
        $publishedAt = date('Y-m-d H:i:s');
    }
    $values['published_at'] = $publishedInput;

    $uploadError = null;
    $newImage = handle_image_upload($_FILES['cover_image'] ?? [], $uploadError, 'blog');
    if ($uploadError) {
        $errors[] = $uploadError;
    }

    $videoUrlInput = trim($_POST['video_url'] ?? '');
    $removeVideo = isset($_POST['remove_video']);
    $newYoutubeId = null;
    if ($videoUrlInput !== '') {
        $newYoutubeId = extract_youtube_id($videoUrlInput);
        if (!$newYoutubeId) {
            $errors[] = 'Geçerli bir YouTube video linki girin (youtube.com/watch?v=... veya youtu.be/... formatında).';
        }
    }

    if (empty($errors)) {
        $pdo = db();
        $baseSlug = slugify($values['title']);
        $slug = unique_slug($pdo, 'blog_posts', $baseSlug, $id);
        $coverImage = $newImage ?? ($existing['cover_image'] ?? null);
        $readTime = $values['read_time'] !== '' ? $values['read_time'] : estimate_read_time($values['content']);

        $videoValue = $existing['video'] ?? null;
        if ($newYoutubeId) {
            $videoValue = $newYoutubeId;
        } elseif ($removeVideo) {
            $videoValue = null;
        }

        if ($id) {
            if ($newImage && !empty($existing['cover_image'])) {
                delete_uploaded_image($existing['cover_image'], 'blog');
            }
            $stmt = $pdo->prepare(
                'UPDATE blog_posts SET title=:title, slug=:slug, tag=:tag, excerpt=:excerpt, content=:content,
                    read_time=:read_time, cover_image=:cover, video=:video, status=:status, published_at=:pub, updated_at=:now
                 WHERE id=:id'
            );
            $stmt->execute([
                'title'     => $values['title'],
                'slug'      => $slug,
                'tag'       => $values['tag'] ?: null,
                'excerpt'   => $values['excerpt'] ?: null,
                'content'   => $values['content'],
                'read_time' => $readTime,
                'cover'     => $coverImage,
                'video'     => $videoValue,
                'status'    => $values['status'],
                'pub'       => $publishedAt,
                'now'       => date('Y-m-d H:i:s'),
                'id'        => $id,
            ]);
            set_flash('success', 'Yazı güncellendi.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO blog_posts (title, slug, tag, excerpt, content, read_time, cover_image, video, status, published_at, created_by)
                 VALUES (:title, :slug, :tag, :excerpt, :content, :read_time, :cover, :video, :status, :pub, :author)'
            );
            $stmt->execute([
                'title'     => $values['title'],
                'slug'      => $slug,
                'tag'       => $values['tag'] ?: null,
                'excerpt'   => $values['excerpt'] ?: null,
                'content'   => $values['content'],
                'read_time' => $readTime,
                'cover'     => $coverImage,
                'video'     => $videoValue,
                'status'    => $values['status'],
                'pub'       => $publishedAt,
                'author'    => current_user()['id'],
            ]);
            set_flash('success', 'Yazı eklendi.');
        }

        header('Location: blog.php');
        exit;
    }
}

$pageTitle = $id ? 'Yazıyı Düzenle' : 'Yeni Blog Yazısı';
$activeNav = 'blog';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1><?= $id ? 'Yazıyı Düzenle' : 'Yeni Blog Yazısı' ?></h1>
  <a href="blog.php" class="btn-small">&larr; Listeye Dön</a>
</div>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= h($err) ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="form-card" novalidate>
  <?= csrf_field() ?>
  <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

  <label>Başlık
    <input type="text" name="title" required maxlength="200" value="<?= h($values['title']) ?>">
  </label>

  <label>Kategori Etiketi <span class="hint">(ör. "Network Çözümleri" — kart üzerinde görünür)</span>
    <input type="text" name="tag" maxlength="60" value="<?= h($values['tag']) ?>">
  </label>

  <label>Özet <span class="hint">(kart önizlemesinde görünecek kısa açıklama)</span>
    <textarea name="excerpt" maxlength="400" rows="2"><?= h($values['excerpt']) ?></textarea>
  </label>

  <label>İçerik <span class="hint">(her paragrafı boş bir satırla ayır)</span>
    <textarea name="content" required rows="14"><?= h($values['content']) ?></textarea>
  </label>

  <label>Okuma Süresi <span class="hint">(boş bırakılırsa içerik uzunluğuna göre otomatik hesaplanır)</span>
    <input type="text" name="read_time" maxlength="30" placeholder="ör. 3 dk okuma" value="<?= h($values['read_time']) ?>">
  </label>

  <label>Kapak Görseli <span class="hint">(JPG, PNG veya WEBP — maks. 4 MB)</span>
    <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
  </label>
  <?php if (!empty($existing['cover_image'])): ?>
    <img src="<?= h(UPLOAD_BASE_URL . 'blog/' . $existing['cover_image']) ?>" alt="" class="current-thumb">
  <?php endif; ?>

  <label>YouTube Video Linki <span class="hint">(opsiyonel — youtube.com/watch?v=... veya youtu.be/... linkini yapıştır. Kapak görseli yüklenmişse video oynamadan önce o görünür; kapak görseli yüklenmezse videonun kendi YouTube thumbnail'i otomatik kullanılır.)</span>
    <input type="url" name="video_url" maxlength="300" placeholder="https://www.youtube.com/watch?v=..." value="<?= h(!empty($existing['video']) ? 'https://www.youtube.com/watch?v=' . $existing['video'] : '') ?>">
  </label>
  <?php if (!empty($existing['video'])): ?>
    <label class="checkbox-inline">
      <input type="checkbox" name="remove_video" value="1"> Mevcut videoyu kaldır
    </label>
  <?php endif; ?>

  <div class="form-row">
    <label>Durum
      <select name="status">
        <option value="draft" <?= $values['status'] === 'draft' ? 'selected' : '' ?>>Taslak</option>
        <option value="published" <?= $values['status'] === 'published' ? 'selected' : '' ?>>Yayında</option>
      </select>
    </label>
    <label>Yayın Tarihi <span class="hint">(boş bırakılırsa yayınlandığı an atanır)</span>
      <input type="datetime-local" name="published_at" value="<?= h(str_replace(' ', 'T', substr($values['published_at'], 0, 16))) ?>">
    </label>
  </div>

  <button type="submit" class="btn-primary"><?= $id ? 'Güncelle' : 'Yazıyı Ekle' ?></button>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
