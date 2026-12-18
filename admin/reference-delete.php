<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: references.php');
    exit;
}
require_csrf();

$id = (int) ($_POST['id'] ?? 0);
if ($id) {
    db()->prepare('DELETE FROM client_references WHERE id = :id')->execute(['id' => $id]);
    set_flash('success', 'Kurum silindi.');
}

header('Location: references.php');
exit;
