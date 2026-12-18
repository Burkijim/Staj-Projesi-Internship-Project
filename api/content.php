<?php
/**
 * Genel (herkese açık) içerik API'si — giriş gerektirmez, sadece admin
 * panelinden YAYINDA olarak işaretlenmiş içeriği okur. Taslaklar, kullanıcı
 * bilgileri, şifre hash'leri gibi hiçbir hassas veri buradan dönmez.
 *
 * Kullanım: /api/content.php?type=news|partners|blog
 */
require_once __DIR__ . '/../admin/config.php';
require_once __DIR__ . '/../admin/includes/db.php';

header('Content-Type: application/json; charset=utf-8');
// Aynı siteden çağrılacağı için CORS'a gerek yok; yine de zararsız.
header('X-Content-Type-Options: nosniff');

$type = $_GET['type'] ?? '';
$now = date('Y-m-d H:i:s');
$fallbackImg = 'images/dukasim-logo2.png';

try {
    switch ($type) {
        case 'news':
            $stmt = db()->prepare(
                "SELECT title, excerpt, cover_image FROM news
                 WHERE status = 'published' AND (published_at IS NULL OR published_at <= :now)
                 ORDER BY published_at DESC, created_at DESC
                 LIMIT 12"
            );
            $stmt->execute(['now' => $now]);
            $out = array_map(function ($r) use ($fallbackImg) {
                return [
                    'title'   => $r['title'],
                    'excerpt' => $r['excerpt'] ?? '',
                    'img'     => $r['cover_image'] ? ('admin/uploads/news/' . $r['cover_image']) : $fallbackImg,
                ];
            }, $stmt->fetchAll());
            break;

        case 'partners':
            $rows = db()->query('SELECT name, logo FROM partners ORDER BY sort_order ASC, name ASC')->fetchAll();
            $out = array_map(function ($r) {
                return [
                    'name' => $r['name'],
                    'src'  => 'admin/uploads/partners/' . $r['logo'],
                ];
            }, $rows);
            break;

        case 'blog':
            $stmt = db()->prepare(
                "SELECT slug, tag, read_time, title, excerpt, content, cover_image, video FROM blog_posts
                 WHERE status = 'published' AND (published_at IS NULL OR published_at <= :now)
                 ORDER BY published_at DESC, created_at DESC
                 LIMIT 30"
            );
            $stmt->execute(['now' => $now]);
            $out = array_map(function ($r) use ($fallbackImg) {
                $paragraphs = preg_split('/\n\s*\n/', trim($r['content']));
                // Kapak görseli elle yüklenmemiş ama bir YouTube videosu
                // eklenmişse, jenerik logo yerine videonun kendi YouTube
                // thumbnail'ini kullan. Böylece kart önizlemesinde her zaman
                // videoya ait bir görsel görünür, "dukasim logosu" değil.
                if ($r['cover_image']) {
                    $img = 'admin/uploads/blog/' . $r['cover_image'];
                } elseif (!empty($r['video'])) {
                    $img = 'https://img.youtube.com/vi/' . $r['video'] . '/hqdefault.jpg';
                } else {
                    $img = $fallbackImg;
                }
                return [
                    'id'       => $r['slug'],
                    'tag'      => $r['tag'] ?? '',
                    'readTime' => $r['read_time'] ?? '',
                    'title'    => $r['title'],
                    'excerpt'  => $r['excerpt'] ?? '',
                    'img'      => $img,
                    'video' => !empty($r['video'])? ('https://www.youtube.com/embed/' . $r['video']): null,
                    'content'  => $paragraphs,
                ];
            }, $stmt->fetchAll());
            break;

        case 'solutions':
            $stmt = db()->query(
                "SELECT slug, title, short_desc, content, image FROM solutions
                 WHERE status = 'published'
                 ORDER BY sort_order ASC, title ASC"
            );
            $out = array_map(function ($r) use ($fallbackImg) {
                $paragraphs = preg_split('/\n\s*\n/', trim($r['content']));
                return [
                    'id'      => $r['slug'],
                    'title'   => $r['title'],
                    'desc'    => $r['short_desc'] ?? '',
                    'img'     => $r['image'] ? ('admin/uploads/solutions/' . $r['image']) : $fallbackImg,
                    'content' => $paragraphs,
                ];
            }, $stmt->fetchAll());
            break;

        case 'references':
            $rows = db()->query('SELECT name FROM client_references ORDER BY sort_order ASC, name ASC')->fetchAll();
            $out = array_map(function ($r) {
                return ['name' => $r['name']];
            }, $rows);
            break;

        default:
            http_response_code(400);
            echo json_encode(['error' => 'Geçersiz tip. type=news, type=partners, type=blog, type=solutions veya type=references kullanın.']);
            exit;
    }

    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    error_log('api/content.php hatası: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Sunucu hatası']);
}
