<?php

/** Türkçe karakterleri de düzgün çeviren basit slug üretici. */
function slugify(string $text): string
{
    $map = [
        'ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ı' => 'i', 'I' => 'i',
        'İ' => 'i', 'ö' => 'o', 'Ö' => 'o', 'ş' => 's', 'Ş' => 's', 'ü' => 'u', 'Ü' => 'u',
    ];
    $text = strtr($text, $map);
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'haber';
}

/** Aynı slug varsa sonuna -2, -3... ekleyerek benzersiz hale getirir. */
function unique_slug(PDO $pdo, string $table, string $base, ?int $excludeId = null): string
{
    $allowedTables = ['news', 'blog_posts', 'solutions'];
    if (!in_array($table, $allowedTables, true)) {
        throw new InvalidArgumentException('Geçersiz tablo adı.');
    }
    $slug = $base;
    $i = 2;
    while (true) {
        $sql = "SELECT COUNT(*) FROM {$table} WHERE slug = :slug";
        $params = ['slug' => $slug];
        if ($excludeId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ((int) $stmt->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $i;
        $i++;
    }
}

/**
 * Yüklenen görseli güvenli şekilde işler: uzantı/mime kontrolü yapar,
 * GD ile yeniden encode ederek olası zararlı payload'ları temizler,
 * rastgele bir dosya adıyla kaydeder. Başarısızsa null döner ve
 * $error değişkenine mesaj yazar.
 * $subdir: 'news', 'partners' veya 'blog' — uploads/ altındaki klasör.
 */
function handle_image_upload(array $file, ?string &$error, string $subdir = 'news'): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // görsel opsiyonel, yüklenmediyse sorun değil
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Görsel yüklenirken bir hata oluştu.';
        return null;
    }
    if ($file['size'] > MAX_UPLOAD_BYTES) {
        $error = 'Görsel çok büyük (maksimum ' . (MAX_UPLOAD_BYTES / 1024 / 1024) . ' MB).';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXT, true)) {
        $error = 'Sadece JPG, PNG veya WEBP yükleyebilirsiniz.';
        return null;
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        $error = 'Dosya geçerli bir görsel değil.';
        return null;
    }

    // GD ile yeniden encode ederek dosyayı "temizliyoruz" — bu, dosya
    // içine gizlenmiş zararlı kod (polyglot dosya) riskini ortadan kaldırır.
    // PNG logo şeffaflığını korumak istiyoruz (partner logoları için önemli),
    // o yüzden PNG olarak yüklenenleri PNG, diğerlerini JPG olarak kaydediyoruz.
    switch ($imageInfo['mime']) {
        case 'image/jpeg':
            $src = imagecreatefromjpeg($file['tmp_name']);
            $outExt = 'jpg';
            break;
        case 'image/png':
            $src = imagecreatefrompng($file['tmp_name']);
            $outExt = 'png';
            break;
        case 'image/webp':
            $src = function_exists('imagecreatefromwebp') ? imagecreatefromwebp($file['tmp_name']) : false;
            $outExt = 'jpg';
            break;
        default:
            $src = false;
            $outExt = 'jpg';
    }
    if ($src === false) {
        $error = 'Görsel okunamadı, lütfen başka bir dosya deneyin.';
        return null;
    }

    $targetDir = UPLOAD_BASE_DIR . $subdir . '/';
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
        $error = 'Yükleme klasörü oluşturulamadı.';
        return null;
    }

    $newName = bin2hex(random_bytes(16)) . '.' . $outExt;
    $destination = $targetDir . $newName;

    if ($outExt === 'png') {
        imagesavealpha($src, true);
        $ok = imagepng($src, $destination, 6);
    } else {
        $ok = imagejpeg($src, $destination, 87);
    }
    imagedestroy($src);

    if (!$ok) {
        $error = 'Görsel kaydedilemedi.';
        return null;
    }

    return $newName;
}

function delete_uploaded_image(?string $filename, string $subdir = 'news'): void
{
    if (!$filename) {
        return;
    }
    $path = UPLOAD_BASE_DIR . $subdir . '/' . basename($filename); // basename: path traversal'a karşı
    if (is_file($path)) {
        @unlink($path);
    }
}

/**
 * YouTube linkinden video ID'sini çıkarır. Farklı YouTube link
 * biçimlerini (watch?v=, youtu.be/, embed/, shorts/) destekler.
 * Tanınmayan/geçersiz bir link verilirse null döner.
 */
function extract_youtube_id(string $url): ?string
{
    $patterns = [
        '~youtube\.com/watch\?[^\s]*[?&]?v=([A-Za-z0-9_-]{11})~i',
        '~youtu\.be/([A-Za-z0-9_-]{11})~i',
        '~youtube\.com/embed/([A-Za-z0-9_-]{11})~i',
        '~youtube\.com/shorts/([A-Za-z0-9_-]{11})~i',
    ];
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $url, $m)) {
            return $m[1];
        }
    }
    return null;
}

/** İçerik metnindeki kelime sayısına göre "X dk okuma" tahmini üretir. */
function estimate_read_time(string $content): string
{
    $wordCount = str_word_count(strip_tags($content));
    $minutes = max(1, (int) ceil($wordCount / 180));
    return $minutes . ' dk okuma';
}

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// =========================================================================
// EK GÜVENLİK KATMANI — Injection tespiti (mail.php'deki mantığın PHP
// karşılığı, admin paneli için). Admin paneli, ana siteki "Bize Ulaşın"
// formundan daha hassas (giriş ekranı + içerik yönetimi + kullanıcı
// yönetimi) olduğu için burada koruma bir kademe daha sıkı:
//   - Prepared statement'lar zaten gerçek SQL injection'ı engelliyor,
//     ama şüpheli bir payload'ı DATABASE'E HİÇ GÖNDERMEDEN reddediyoruz.
//   - Tespit edilen her deneme error_log'a IP ile birlikte yazılıyor.
//   - Kullanıcıya hangi desenin yakalandığı asla söylenmiyor (genel
//     hata mesajı) — saldırganın payload'ı ayarlamasına yardım etmemek
//     için.
// =========================================================================

function detect_sql_injection(string $value): bool
{
    return preg_match('/(\bfrom\b|\bselect\b|\binsert\b|\bdelete\b|\bunion\b|\bwhere\b|drop\s+table|show\s+tables|information_schema|#|\*|--|;|\/\*|\\\\)/i', $value) === 1;
}

function detect_xss(string $value): bool
{
    if (preg_match('/<\s*\/?\s*[a-z][a-z0-9-]*(?:\s[^>]*)?>/i', $value) === 1) {
        return true; // herhangi bir HTML etiketi
    }
    $tehlikeliDesenler = ['/javascript\s*:/i', '/on[a-z]+\s*=/i', '/data\s*:/i', '/vbscript\s*:/i'];
    foreach ($tehlikeliDesenler as $desen) {
        if (preg_match($desen, $value) === 1) {
            return true;
        }
    }
    return false;
}

function detect_injection(string $value): bool
{
    return detect_xss($value) || detect_sql_injection($value);
}

/**
 * $fields: ['alan_adı' => $değer, ...] — her birini injection'a karşı
 * tarar. Şüpheli bulursa true döner, log'a yazar ve $flaggedField'a
 * hangi alan olduğunu (SADECE loglama/debug amaçlı, kullanıcıya
 * gösterilmez) yazar.
 */
function request_has_injection(array $fields, ?string &$flaggedField = null): bool
{
    foreach ($fields as $name => $value) {
        if (!is_string($value) || $value === '') {
            continue;
        }
        if (detect_injection($value)) {
            $flaggedField = $name;
            error_log(sprintf(
                'Admin panel injection tespiti — alan=%s ip=%s uri=%s',
                $name,
                $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
                $_SERVER['REQUEST_URI'] ?? ''
            ));
            return true;
        }
    }
    return false;
}

/** Admin panelin tüm sayfalarında kullanılan güvenlik HTTP header'ları. */
function send_security_headers(): void
{
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}
