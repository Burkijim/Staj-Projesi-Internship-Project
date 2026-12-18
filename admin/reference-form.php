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
    $stmt = db()->prepare('SELECT * FROM client_references WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();
    if (!$existing) {
        set_flash('error', 'Kurum bulunamadı.');
        header('Location: references.php');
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

    if ($values['name'] === '' || mb_strlen($values['name']) > 150) {
        $errors[] = 'Kurum adı gerekli ve 150 karakteri geçmemeli.';
    }

    if (empty($errors)) {
        $pdo = db();

        if ($id) {
            $stmt = $pdo->prepare('UPDATE client_references SET name=:name, sort_order=:sort WHERE id=:id');
            $stmt->execute(['name' => $values['name'], 'sort' => $values['sort_order'], 'id' => $id]);
            set_flash('success', 'Kurum güncellendi.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO client_references (name, sort_order) VALUES (:name, :sort)');
            $stmt->execute(['name' => $values['name'], 'sort' => $values['sort_order']]);
            set_flash('success', 'Kurum eklendi.');
        }

        header('Location: references.php');
        exit;
    }
}

$pageTitle = $id ? 'Kurumu Düzenle' : 'Yeni Kurum';
$activeNav = 'references';
require __DIR__ . '/includes/layout_top.php';
?>

<div class="content-header">
  <h1><?= $id ? 'Kurumu Düzenle' : 'Yeni Kurum' ?></h1>
  <a href="references.php" class="btn-small">&larr; Listeye Dön</a>
</div>

<?php foreach ($errors as $err): ?>
  <div class="alert alert-error"><?= h($err) ?></div>
<?php endforeach; ?>

<form method="post" class="form-card" novalidate>
  <?= csrf_field() ?>
  <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

  <label>Kurum Adı <span class="hint">(ör. "TAV Havalimanları")</span>
    <input type="text" name="name" required maxlength="150" value="<?= h($values['name']) ?>">
  </label>

  <label>Sıra <span class="hint">(küçük sayı önce gösterilir)</span>
    <input type="number" name="sort_order" value="<?= (int) $values['sort_order'] ?>" step="1">
  </label>

  <button type="submit" class="btn-primary"><?= $id ? 'Güncelle' : 'Kurumu Ekle' ?></button>
</form>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
