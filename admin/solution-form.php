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
    $stmt = db()->prepare('SELECT * FROM solutions WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        set_flash('error', 'Çözüm bulunamadı.');
        header('Location: solutions.php');
        exit;
    }
}

$errors = [];
$values = [
    'title'      => $existing['title'] ?? '',
    'short_desc' => $existing['short_desc'] ?? '',
    'content'    => $existing['content'] ?? '',
    'sort_order' => $existing['sort_order'] ?? 0,
    'status'     => $existing['status'] ?? 'draft',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $values['title']      = trim($_POST['title'] ?? '');
    $values['short_desc'] = trim($_POST['short_desc'] ?? '');
    $values['content']    = trim($_POST['content'] ?? '');
    $values['sort_order'] = (int) ($_POST['sort_order'] ?? 0);
    $values['status']     = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

    if (request_has_injection([
        'title'      => $values['title'],
        'short_desc' => $values['short_desc'],
        'content'    => $values['content'],
    ])) {
        $errors[] = 'Girdiğiniz bilgilerde izin verilmeyen karakterler/kod tespit edildi. Lütfen sadece normal metin girin.';
    }

    if ($values['title'] === '' || mb_strlen($values['title']) > 200) {
        $errors[] = 'Başlık gerekli ve 200 karakteri geçmemeli.';
    }
    if (mb_strlen($values['short_desc']) > 300) {
        $errors[] = 'Kısa açıklama 300 karakteri geçmemeli.';
    }
    if ($values['content'] === '') {
        $errors[] = 'İçerik boş olamaz.';
    }

    $uploadError = null;
    $newImage = handle_image_upload($_FILES['image'] ?? [], $uploadError, 'solutions');
    if ($uploadError) {
        $errors[] = $uploadError;
    }

    if (empty($errors)) {
        $pdo = db();
        $baseSlug = slugify($values['title']);
        $slug = unique_slug($pdo, 'solutions', $baseSlug, $id);
        $image = $newImage ?? ($existing['image'] ?? null);

        if ($id) {
            if ($newImage && !empty($existing['image'])) {
                delete_uploaded_image($existing['image'], 'solutions');
            }
            $stmt = $pdo->prepare(
                'UPDATE solutions SET title=:title, slug=:slug, short_desc=:short_desc, content=:content,
                    image=:image, sort_order=:sort, status=:status, updated_at=:now
                 WHERE id=:id'
            );
            $stmt->execute([
                'title'      => $values['title'],
                'slug'       => $slug,
                'short_desc' => $values['short_desc'] ?: null,
                'content'    => $values['content'],
                'image'      => $image,
                'sort'       => $values['sort_order'],
                'status'     => $values['status'],
                'now'        => date('Y-m-d H:i:s'),
                'id'         => $id,
            ]);
            set_flash('success', 'Çözüm güncellendi.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO solutions (title, slug, short_desc, content, image, sort_order, status, created_by)
                 VALUES (:title, :slug, :short_desc, :content, :image, :sort, :status, :author)'
            );
            $stmt->execute([
                'title'      => $values['title'],
                'slug'       => $slug,
                'short_desc' => $values['short_desc'] ?: null,
                'content'    => $values['content'],
                'image'      => $image,
                'sort'       => $values['sort_order'],
                'status'     => $values['status'],
                'author'     => current_user()['id'],
            ]);
            set_flash('success', 'Çözüm eklendi.');
        }

        header('Location: solutions.php');
        exit;
    }
}

$pageTitle = $id ? 'Çözümü Düzenle' : 'Yeni Çözüm';
$activeNav = 'solutions';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1><?= $id ? 'Çözümü Düzenle' : 'Yeni Çözüm' ?></h1>
  <a href="solutions.php" class="btn-small">&larr; Listeye Dön</a>
</div>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= h($err) ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="form-card" novalidate>
  <?= csrf_field() ?>
  <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

  <label>Başlık <span class="hint">(ör. "Ağ Teknolojileri")</span>
    <input type="text" name="title" required maxlength="200" value="<?= h($values['title']) ?>">
  </label>

  <label>Kısa Açıklama <span class="hint">(kart üzerinde görünen 1-2 cümlelik özet)</span>
    <textarea name="short_desc" maxlength="300" rows="2"><?= h($values['short_desc']) ?></textarea>
  </label>

  <label>Detay İçeriği <span class="hint">(kart tıklandığında açılan tam metin — her paragrafı boş bir satırla ayır)</span>
    <textarea name="content" required rows="14"><?= h($values['content']) ?></textarea>
  </label>

  <label>Görsel <span class="hint">(JPG, PNG veya WEBP, maks. 4 MB — yüklenmezse mevcut/varsayılan görsel kullanılır)</span>
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
  </label>
  <?php if (!empty($existing['image'])): ?>
    <img src="<?= h(UPLOAD_BASE_URL . 'solutions/' . $existing['image']) ?>" alt="" class="current-thumb">
  <?php endif; ?>

  <div class="form-row">
    <label>Sıra <span class="hint">(küçük sayı önce gösterilir)</span>
      <input type="number" name="sort_order" value="<?= (int) $values['sort_order'] ?>" step="1">
    </label>
    <label>Durum
      <select name="status">
        <option value="draft" <?= $values['status'] === 'draft' ? 'selected' : '' ?>>Taslak</option>
        <option value="published" <?= $values['status'] === 'published' ? 'selected' : '' ?>>Yayında</option>
      </select>
    </label>
  </div>

  <button type="submit" class="btn-primary"><?= $id ? 'Güncelle' : 'Çözümü Ekle' ?></button>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
