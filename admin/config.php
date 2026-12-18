<?php
/**
 * Dukasim Admin Panel — Yapılandırma
 *
 * MySQL yerine SQLite kullanıyoruz — cPanel'de ayrı bir veritabanı
 * oluşturma yetkisi gerektirmez. data/database.sqlite dosyası ilk
 * çalıştırmada otomatik oluşur, elle bir şey yapmana gerek yok.
 */

// --- Veritabanı: SQLite kullanıyoruz — cPanel'de ayrı bir MySQL veritabanı
// oluşturma yetkisi/izni gerekmez, PHP kendi başına tek bir dosyaya
// okuyup yazıyor. Tek şart: bu dosyanın bulunduğu "data" klasörünün
// PHP tarafından yazılabilir olması (çoğu hosting'de varsayılan olarak
// zaten öyledir).
define('DB_PATH', __DIR__ . '/data/database.sqlite');

// --- Genel ayarlar ---
define('SITE_NAME', 'Dukasim Admin Panel');
define('UPLOAD_BASE_DIR', __DIR__ . '/uploads/');   // sunucu dosya yolu (ana klasör)
define('UPLOAD_BASE_URL', 'uploads/');              // tarayıcıdan erişim yolu (admin/ altına göre)
define('UPLOAD_DIR', UPLOAD_BASE_DIR . 'news/');    // geriye dönük uyumluluk için (haberler)
define('UPLOAD_URL', UPLOAD_BASE_URL . 'news/');
define('MAX_UPLOAD_BYTES', 4 * 1024 * 1024);        // 4 MB (görsel)
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);

// --- Giriş güvenliği ---
define('MAX_LOGIN_ATTEMPTS', 5);      // bu kadar başarısız denemeden sonra
define('LOGIN_LOCKOUT_MINUTES', 15);  // bu süre boyunca kilitlenir

// --- Oturum ayarları (session cookie'yi güvenli hale getirir) ---
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', '0'); // canlıda hata detaylarını kullanıcıya gösterme
date_default_timezone_set('Europe/Istanbul');
