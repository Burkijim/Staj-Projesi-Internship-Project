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
    $stmt = db()->prepare('SELECT * FROM partners WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        set_flash('error', 'Marka bulunamadı.');
        header('Location: partners.php');
        exit;
    }
}

$errors = [];
$values = [
    'name'       => $existing['name'] ?? '',
    'sort_order' => $existing['sort_order'] ?? 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $values['name']       = trim($_POST['name'] ?? '');
    $values['sort_order'] = (int) ($_POST['sort_order'] ?? 0);

    if (request_has_injection(['name' => $values['name']])) {
        $errors[] = 'Girdiğiniz bilgilerde izin verilmeyen karakterler/kod tespit edildi. Lütfen sadece normal metin girin.';
    }

    if ($values['name'] === '' || mb_strlen($values['name']) > 100) {
        $errors[] = 'Marka adı gerekli ve 100 karakteri geçmemeli.';
    }

    $uploadError = null;
    $newLogo = handle_image_upload($_FILES['logo'] ?? [], $uploadError, 'partners');
    if ($uploadError) {
        $errors[] = $uploadError;
    }
    if (!$id && !$newLogo) {
        $errors[] = 'Logo görseli gerekli.';
    }

    if (empty($errors)) {
        $pdo = db();
        $logo = $newLogo ?? ($existing['logo'] ?? null);

        if ($id) {
            if ($newLogo && !empty($existing['logo'])) {
                delete_uploaded_image($existing['logo'], 'partners');
            }
            $stmt = $pdo->prepare('UPDATE partners SET name=:name, logo=:logo, sort_order=:sort WHERE id=:id');
            $stmt->execute(['name' => $values['name'], 'logo' => $logo, 'sort' => $values['sort_order'], 'id' => $id]);
            set_flash('success', 'Marka güncellendi.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO partners (name, logo, sort_order) VALUES (:name, :logo, :sort)');
            $stmt->execute(['name' => $values['name'], 'logo' => $logo, 'sort' => $values['sort_order']]);
            set_flash('success', 'Marka eklendi.');
        }

        header('Location: partners.php');
        exit;
    }
}

$pageTitle = $id ? 'Markayı Düzenle' : 'Yeni Marka';
$activeNav = 'partners';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1><?= $id ? 'Markayı Düzenle' : 'Yeni Marka' ?></h1>
  <a href="partners.php" class="btn-small">&larr; Listeye Dön</a>
</div>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= h($err) ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="form-card" novalidate>
  <?= csrf_field() ?>
  <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

  <label>Marka Adı
    <input type="text" name="name" required maxlength="100" value="<?= h($values['name']) ?>">
  </label>

  <label>Logo <span class="hint">(JPG, PNG veya WEBP — şeffaf PNG önerilir, maks. 4 MB)</span>
    <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" <?= $id ? '' : 'required' ?>>
  </label>
  <?php if (!empty($existing['logo'])): ?>
    <img src="<?= h(UPLOAD_BASE_URL . 'partners/' . $existing['logo']) ?>" alt="" class="current-thumb current-thumb-logo">
  <?php endif; ?>

  <label>Sıra <span class="hint">(küçük sayı önce gösterilir)</span>
    <input type="number" name="sort_order" value="<?= (int) $values['sort_order'] ?>" step="1">
  </label>

  <button type="submit" class="btn-primary"><?= $id ? 'Güncelle' : 'Markayı Ekle' ?></button>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
