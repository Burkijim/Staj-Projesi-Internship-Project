<?php
/**
 * Giriş yapılmış sayfalarda kullanılan ortak üst şablon.
 * Kullanım: require_login() çağrıldıktan sonra, sayfa başında include et.
 * $pageTitle ve $activeNav değişkenlerini include'dan önce tanımla.
 */
$pageTitle = $pageTitle ?? SITE_NAME;
$activeNav = $activeNav ?? '';
$user = current_user();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title><?= h($pageTitle) ?> — <?= h(SITE_NAME) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="app">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="../images/dukasim-logo2.png" alt="Dukasim">
      <span>Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
      <a href="index.php" class="<?= $activeNav === 'news' ? 'active' : '' ?>">Haberler</a>
      <a href="solutions.php" class="<?= $activeNav === 'solutions' ? 'active' : '' ?>">Çözümlerimiz</a>
      <a href="partners.php" class="<?= $activeNav === 'partners' ? 'active' : '' ?>">Ortak Markalar</a>
      <a href="references.php" class="<?= $activeNav === 'references' ? 'active' : '' ?>">Bize Güvenen Kurumlar</a>
      <a href="blog.php" class="<?= $activeNav === 'blog' ? 'active' : '' ?>">Blog</a>
      <a href="users.php" class="<?= $activeNav === 'users' ? 'active' : '' ?>">Kullanıcılar</a>
    </nav>
    <div class="sidebar-footer">
      <div class="sidebar-user"><?= h($user['full_name'] ?? '') ?></div>
      <a href="logout.php" class="sidebar-logout">Çıkış Yap</a>
    </div>
  </aside>

  <main class="content">
    <?php if ($flash): ?>
      <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>
