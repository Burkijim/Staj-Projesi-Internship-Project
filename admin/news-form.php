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
    $stmt = db()->prepare('SELECT * FROM news WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        set_flash('error', 'Haber bulunamadı.');
        header('Location: index.php');
        exit;
    }
}

$errors = [];
$values = [
    'title'        => $existing['title'] ?? '',
    'excerpt'      => $existing['excerpt'] ?? '',
    'content'      => $existing['content'] ?? '',
    'status'       => $existing['status'] ?? 'draft',
    'published_at' => $existing['published_at'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $values['title']   = trim($_POST['title'] ?? '');
    $values['excerpt'] = trim($_POST['excerpt'] ?? '');
    $values['content'] = trim($_POST['content'] ?? '');
    $values['status']  = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    $publishedInput    = trim($_POST['published_at'] ?? '');

    if (request_has_injection([
        'title'   => $values['title'],
        'excerpt' => $values['excerpt'],
        'content' => $values['content'],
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
        $publishedAt = date('Y-m-d H:i:s'); // yayınla ama tarih verilmediyse şimdi
    }
    $values['published_at'] = $publishedInput;

    $uploadError = null;
    $newImage = handle_image_upload($_FILES['cover_image'] ?? [], $uploadError, 'news');
    if ($uploadError) {
        $errors[] = $uploadError;
    }

    if (empty($errors)) {
        $pdo = db();
        $baseSlug = slugify($values['title']);
        $slug = unique_slug($pdo, 'news', $baseSlug, $id);
        $coverImage = $newImage ?? ($existing['cover_image'] ?? null);

        if ($id) {
            if ($newImage && !empty($existing['cover_image'])) {
                delete_uploaded_image($existing['cover_image'], 'news');
            }
            $stmt = $pdo->prepare(
                'UPDATE news SET title=:title, slug=:slug, excerpt=:excerpt, content=:content,
                    cover_image=:cover, status=:status, published_at=:pub, updated_at=CURRENT_TIMESTAMP
                 WHERE id=:id'
            );
            $stmt->execute([
                'title'   => $values['title'],
                'slug'    => $slug,
                'excerpt' => $values['excerpt'] ?: null,
                'content' => $values['content'],
                'cover'   => $coverImage,
                'status'  => $values['status'],
                'pub'     => $publishedAt,
                'id'      => $id,
            ]);
            set_flash('success', 'Haber güncellendi.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO news (title, slug, excerpt, content, cover_image, status, published_at, created_by)
                 VALUES (:title, :slug, :excerpt, :content, :cover, :status, :pub, :author)'
            );
            $stmt->execute([
                'title'   => $values['title'],
                'slug'    => $slug,
                'excerpt' => $values['excerpt'] ?: null,
                'content' => $values['content'],
                'cover'   => $coverImage,
                'status'  => $values['status'],
                'pub'     => $publishedAt,
                'author'  => current_user()['id'],
            ]);
            set_flash('success', 'Haber eklendi.');
        }

        header('Location: index.php');
        exit;
    }
}

$pageTitle = $id ? 'Haberi Düzenle' : 'Yeni Haber';
$activeNav = 'news';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1><?= $id ? 'Haberi Düzenle' : 'Yeni Haber' ?></h1>
  <a href="index.php" class="btn-small">&larr; Listeye Dön</a>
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

  <label>Özet <span class="hint">(haber kartında görünecek kısa açıklama, opsiyonel)</span>
    <textarea name="excerpt" maxlength="400" rows="2"><?= h($values['excerpt']) ?></textarea>
  </label>

  <label>İçerik
    <textarea name="content" required rows="12"><?= h($values['content']) ?></textarea>
  </label>

  <label>Kapak Görseli <span class="hint">(JPG, PNG veya WEBP — maks. 4 MB)</span>
    <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
  </label>
  <?php if (!empty($existing['cover_image'])): ?>
    <img src="<?= h(UPLOAD_URL . $existing['cover_image']) ?>" alt="" class="current-thumb">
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

  <button type="submit" class="btn-primary"><?= $id ? 'Güncelle' : 'Haberi Ekle' ?></button>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
