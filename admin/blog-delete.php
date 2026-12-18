<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/helpers.php';

send_security_headers();

require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: blog.php');
    exit;
}
require_csrf();

$id = (int) ($_POST['id'] ?? 0);
if ($id) {
    $stmt = db()->prepare('SELECT cover_image FROM blog_posts WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    if ($row) {
        delete_uploaded_image($row['cover_image'], 'blog');
        db()->prepare('DELETE FROM blog_posts WHERE id = :id')->execute(['id' => $id]);
        set_flash('success', 'Yazı silindi.');
    }
}

header('Location: blog.php');
exit;
