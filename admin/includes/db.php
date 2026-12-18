<?php
require_once __DIR__ . '/../config.php';

/**
 * Hafif otomatik migration — mevcut bir kurulumda tablo zaten varsa ama
 * yeni bir sütun eksikse (ör. video desteği eklendiğinde), install.php
 * tekrar çalıştırılmadan/elle bir şey yapılmadan sütunu ekler. SQLite'ta
 * ADD COLUMN veri kaybı olmadan çalışır.
 */
function migrate_schema(PDO $pdo): void
{
    try {
        $columns = $pdo->query("PRAGMA table_info(blog_posts)")->fetchAll();
        if (empty($columns)) {
            return; // tablo henüz yok (ilk kurulum) — install.php zaten oluşturacak
        }
        $columnNames = array_column($columns, 'name');
        if (!in_array('video', $columnNames, true)) {
            $pdo->exec("ALTER TABLE blog_posts ADD COLUMN video TEXT NULL");
        }
    } catch (Throwable $e) {
        // Migration'ın kendisi kritik değil — burada bir hata olması
        // veritabanı bağlantısının bozuk olduğu anlamına gelmez, sadece
        // migration'ı atla. install.php zaten doğru şemayı kuracak.
        return;
    }
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $isNew = !file_exists(DB_PATH);
        try {
            $dataDir = dirname(DB_PATH);
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON');
            if ($isNew) {
                @chmod(DB_PATH, 0640);
            }
            // Var olan kurulumlarda (install.php tekrar çalıştırılamayacağı
            // için) yeni eklenen tabloların (ör. solutions, client_references)
            // otomatik oluşması için şemayı her bağlantıda idempotent şekilde
            // uyguluyoruz. Tüm CREATE TABLE/INDEX ifadeleri "IF NOT EXISTS"
            // içerdiğinden mevcut veriye asla dokunmaz.
            $schemaFile = __DIR__ . '/../schema.sql';
            if (is_file($schemaFile)) {
                try {
                    $pdo->exec(file_get_contents($schemaFile));
                } catch (Throwable $e) {
                    error_log('Şema uygulama hatası: ' . $e->getMessage());
                }
            }
            migrate_schema($pdo);
        } catch (PDOException $e) {
            error_log('DB bağlantı hatası: ' . $e->getMessage());
            http_response_code(500);
            die('Veritabanına bağlanılamadı. "data" klasörünün PHP tarafından yazılabilir olduğundan emin olun (izin 755 veya 775).');
        }
    }
    return $pdo;
}
