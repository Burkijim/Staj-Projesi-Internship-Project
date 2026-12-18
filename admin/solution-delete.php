<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: solutions.php');
    exit;
}
require_csrf();

$id = (int) ($_POST['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('SELECT image FROM solutions WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        if (!empty($row['image'])) {
            delete_uploaded_image($row['image'], 'solutions');
        }
        db()->prepare('DELETE FROM solutions WHERE id = :id')->execute(['id' => $id]);
        set_flash('success', 'Çözüm silindi.');
    }
}

header('Location: solutions.php');
exit;
