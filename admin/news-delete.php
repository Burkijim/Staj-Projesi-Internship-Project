<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
require_csrf();

$id = (int) ($_POST['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('SELECT cover_image FROM news WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        delete_uploaded_image($row['cover_image'], 'news');
        db()->prepare('DELETE FROM news WHERE id = :id')->execute(['id' => $id]);
        set_flash('success', 'Haber silindi.');
    }
}

header('Location: index.php');
exit;
