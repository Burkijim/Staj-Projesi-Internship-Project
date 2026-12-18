<?php
declare(strict_types=1);

require __DIR__ . "/PHPMailer/src/Exception.php";
require __DIR__ . "/PHPMailer/src/PHPMailer.php";
require __DIR__ . "/PHPMailer/src/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

const SMTP_HOST   = "";
const SMTP_USER   = "";
const SMTP_PASS   = "";
const SMTP_PORT   = ;
const SMTP_SECURE = "";

const GONDEREN_EPOSTA = "";
const ALICI_EPOSTA    = "";
const SITE_ADI         = "";

const DEBUG_MODU = false;

// Formun gerçekten yayında olduğu alan adları — bu listedeki bir kaynaktan
// gelmeyen istekler (başka bir siteden/bot script'inden atılan doğrudan
// POST'lar) reddedilir. Kendi alan adınızı/alt alan adlarınızı buraya ekleyin.
const IZINLI_KAYNAKLAR = [
    "https://dukasim.com.tr",
    "https://www.dukasim.com.tr",
    "https://softcloud.tr/re14/"
];

// Rate limit ayarları: aynı IP için pencere içinde izin verilen istek sayısı
// ve iki istek arasında beklenmesi gereken minimum süre.
const RATE_LIMIT_PENCERE_SN   = 600; // 10 dakika
const RATE_LIMIT_MAX_ISTEK    = 5;
const RATE_LIMIT_MIN_ARALIK_SN = 12;

// Bot zamanlama kontrolü: form yüklendikten en az bu kadar saniye sonra
// gönderilmiş olmalı (botlar genelde formu anında doldurup gönderir).
const MIN_DOLDURMA_SURESI_SN = 3;

// Kabul edilen maksimum istek gövdesi boyutu (byte) — aşırı büyük payload'ları
// belleğe okumadan reddeder.
const MAKS_ISTEK_BOYUTU = 20 * 1024; // 20 KB

// --- Alan bazlı sıkı (whitelist) doğrulama kalıpları --------------------
// "Ad Soyad": yalnızca harfler (Türkçe karakterler dahil), boşluk, tire,
// kesme işareti ve nokta içerebilir. Rakam, açı parantezi vb. kabul edilmez.
const AD_SOYAD_REGEX = '/^[\p{L}\p{M}][\p{L}\p{M} .\'-]{1,119}$/u';

// Telefon: yalnızca rakam, boşluk, +, (), - içerebilir. Boş bırakılabilir
// (zorunlu alan değil) ama doluysa bu kalıba uymak zorundadır.
const TELEFON_REGEX = '/^[0-9+()\s-]{7,20}$/';

// E-posta: FILTER_VALIDATE_EMAIL'e ek olarak, RFC'nin izin verdiği ama
// pratikte spam/injection için istismar edilebilecek egzotik biçimleri
// (tırnaklı yerel-kısım, yorum bloğu vb.) reddeden sıkı bir kalıp.
const EPOSTA_REGEX = '/^[A-Za-z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?(?:\.[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?)+$/';

// --- Injection tespiti (blacklist) --------------------------------------
// Mesaj gibi serbest metin alanlarında whitelist uygulamak pratik değil;
// bunun yerine HTML/script/PHP/XML/SQL enjeksiyonuna işaret eden kalıpları
// tespit edip tüm formu reddediyoruz (mesajı "temizleyip" göndermiyoruz).
const INJECTION_KALIPLARI = [
    '/<\s*script\b/i',                  // <script>
    '/<\s*\/?\s*[a-z!][\s\S]{0,200}?>/i', // herhangi bir HTML/XML etiketi, ör. <img>, <iframe>, </tag>
    '/<\?php/i',                        // PHP açılış etiketi
    '/<\?xml/i',                        // XML bildirim etiketi
    '/<!\[CDATA\[/i',                   // XML CDATA bloğu
    '/<!DOCTYPE/i',                     // DOCTYPE bildirimi
    '/&(#x?[0-9a-f]+|[a-z]+);/i',       // HTML/XML entity kaçışları (&lt; &#60; vb.)
    '/\bon[a-z]+\s*=\s*["\']/i',        // onerror=, onclick= gibi olay işleyicileri
    '/javascript\s*:/i',                // javascript: URI şeması
    '/data\s*:\s*text\/html/i',         // data: URI ile HTML enjeksiyonu
    '/\b(union\s+select|select\s+.+\s+from|insert\s+into|drop\s+table)\b/i', // SQL injection
    '/\b(base64_decode|eval|system|exec|passthru|shell_exec)\s*\(/i', // tehlikeli PHP fonksiyon çağrıları
    '/\{\{.*\}\}/',                     // şablon motoru enjeksiyonu (SSTI)
    
];



// Mesaj: serbest metin ama yine de whitelist. HTML/XML/PHP/JS/şablon/komut
// enjeksiyonunun ihtiyaç duyduğu "kod karakterleri" (< > { } $ ` \ [ ] | ^ ~)
// baştan listede YOK — yani bu karakterlerden biri geçerse regex hiç
// eşleşmez ve mesaj reddedilir. Böylece "bilmediğimiz" enjeksiyon türleri
// (örn. $degisken = foo"\" gibi) de otomatik olarak engellenmiş olur.
const MESAJ_REGEX = '/^[\p{L}\p{N}\p{M}\s.,!?:;\'"\-_()@\/%&*+=#]{1,5000}$/u';

// Kontrol karakterleri (null byte dahil) — görünmez ama başlık/log
// enjeksiyonu veya encoding saldırıları için kullanılabilir. \r ve \n
// ayrıca aşağıda ayrı kontrol ediliyor, burada diğer tüm kontrol
// karakterlerini (0x00-0x1F ve 0x7F) yakalıyoruz.
function kontrolKarakteriIcerirMi(string $deger): bool
{
    return preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $deger) === 1;
}
/**
 * Verilen değer bilinen enjeksiyon kalıplarından (HTML etiketi, PHP/XML
 * açma etiketi, olay işleyici, SQL/şablon enjeksiyonu vb.) birini içeriyor
 * mu? Bu, whitelist kontrolüne EK bir güvenlik katmanıdır.
 */
function injectionIcerirMi(string $deger): bool
{
    foreach (INJECTION_KALIPLARI as $desen) {
        if (preg_match($desen, $deger) === 1) {
            return true;
        }
    }
    return false;
}

// =========================================================================
// EK KATMAN — JS'den PHP'ye taşınan XSS / SQL Injection / e-posta format
// tespiti. Aşağıdaki fonksiyonlar Kaan'ın gönderdiği JavaScript kodunun
// birebir PHP karşılığıdır ve mevcut whitelist + INJECTION_KALIPLARI
// korumasına EK (üçüncü) bir savunma katmanı olarak eklenmiştir.
//
// Not: Orijinal JS'teki detectXss() fonksiyonu 100'den fazla HTML etiketi
// için ayrı ayrı, birbirinin neredeyse aynısı regex içeriyordu ve bu
// regex'lerde bir hata vardı (`[^<](?:(?!</tag>)<[^<])` — `*` niceleyicileri
// eksikti, yani regex olarak pratikte hiçbir zaman doğru eşleşmiyordu).
// Aynı korumayı — "değer içinde HERHANGİ bir HTML etiketi var mı" —
// tek, doğru çalışan bir regex ile sağlayan GENERIC_HTML_TAG_REGEX
// sabitiyle konsolide edildi. Davranış aynı (hatta orijinalinden daha
// güvenilir), ama yüzlerce satır tekrar yerine tek regex kullanılıyor.
// =========================================================================
const GENERIC_HTML_TAG_REGEX = '/<\s*\/?\s*[a-z][a-z0-9-]*(?:\s[^>]*)?>/i';

function detectSqlInjection(string $value): bool
{
    // JS: /(from|select|insert|delete|where|drop table|show tables|#|*|--|\\)/i
    return preg_match('/(from|select|insert|delete|where|drop\s+table|show\s+tables|#|\*|--|\\\\)/i', $value) === 1;
}

function detectSqlInjectionForPassword(string $value): bool
{
    // JS: /(from|select|insert|delete|where|drop table|show tables)/i
    return preg_match('/(from|select|insert|delete|where|drop\s+table|show\s+tables)/i', $value) === 1;
}

function detectXss(mixed $value): bool
{
    if (!is_string($value)) {
        return false;
    }
    if (preg_match(GENERIC_HTML_TAG_REGEX, $value) === 1) {
        return true;
    }
    $tehlikeliDesenler = [
        '/javascript\s*:/i',
        '/on[a-z]+\s*=/i',      // onerror=, onclick=, onload= vb.
        '/data\s*:/i',
        '/vbscript\s*:/i',
    ];
    foreach ($tehlikeliDesenler as $desen) {
        if (preg_match($desen, $value) === 1) {
            return true;
        }
    }
    return false;
}

function detectXssAndSqlInjection(mixed $value): bool
{
    if (detectXss($value)) {
        return true;
    }
    if (is_string($value) && detectSqlInjection($value)) {
        return true;
    }
    return false;
}

function detectXssAndSqlInjectionForPassword(mixed $value): bool
{
    if (detectXss($value)) {
        return true;
    }
    if (is_string($value) && detectSqlInjectionForPassword($value)) {
        return true;
    }
    return false;
}

function emailCheck(string $email): bool
{
    // JS: /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/
    return preg_match('/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/', $email) === 1;
}
// =========================================================================
// EK KATMAN SONU
// =========================================================================

header("Content-Type: application/json; charset=utf-8");

function respond(bool $success, string $message, int $httpCode = 200): void
{
    http_response_code($httpCode);
    echo json_encode(["success" => $success, "message" => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

function clientIp(): string
{
    // Yaygın proxy/CDN başlıklarını da göz önünde bulundur, yoksa REMOTE_ADDR'a düş.
    foreach (["HTTP_CF_CONNECTING_IP", "HTTP_X_FORWARDED_FOR", "REMOTE_ADDR"] as $key) {
        if (!empty($_SERVER[$key])) {
            $val = $_SERVER[$key];
            if ($key === "HTTP_X_FORWARDED_FOR") {
                $val = trim(explode(",", $val)[0]);
            }
            if (filter_var($val, FILTER_VALIDATE_IP)) {
                return $val;
            }
        }
    }
    return "0.0.0.0";
}

/**
 * Basit, dosya tabanlı IP rate limiter. Veritabanı gerektirmez.
 * Eşzamanlı isteklerde yarış durumunu (race condition) önlemek için flock kullanır.
 * Limiter dosyasına erişilemezse (ör. izin sorunu) isteği ENGELLEMEZ (fail-open),
 * böylece bir dosya sistemi sorunu tüm iletişim formunu kilitlemez.
 */
function rateLimitIzinVer(string $ip): bool
{
    $dir = sys_get_temp_dir() . "/dukasim_rl";
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . "/" . hash("sha256", $ip) . ".json";

    $fp = @fopen($file, "c+");
    if (!$fp) {
        return true;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return true;
    }

    $raw = stream_get_contents($fp);
    $log = $raw !== false ? json_decode($raw, true) : [];
    if (!is_array($log)) {
        $log = [];
    }

    $now = time();
    $log = array_values(array_filter($log, static fn($t) => is_int($t) && ($now - $t) < RATE_LIMIT_PENCERE_SN));

    $izinVerildi = true;
    if (!empty($log) && ($now - end($log)) < RATE_LIMIT_MIN_ARALIK_SN) {
        $izinVerildi = false;
    } elseif (count($log) >= RATE_LIMIT_MAX_ISTEK) {
        $izinVerildi = false;
    }

    if ($izinVerildi) {
        $log[] = $now;
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, json_encode($log));
        fflush($fp);
    }

    flock($fp, LOCK_UN);
    fclose($fp);
    return $izinVerildi;
}

register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err["type"], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        if (!headers_sent()) {
            header("Content-Type: application/json; charset=utf-8");
        }
        error_log("mail.php FATAL — " . $err["message"] . " (" . $err["file"] . ":" . $err["line"] . ")");
        $msg = "Sunucu tarafında beklenmeyen bir hata oluştu.";
        if (DEBUG_MODU) {
            $msg .= " [DEBUG: " . $err["message"] . "]";
        }
        echo json_encode(["success" => false, "message" => $msg], JSON_UNESCAPED_UNICODE);
    }
});

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Geçersiz istek yöntemi.", 405);
}

// --- Origin / Referer kontrolü -------------------------------------------
// Tarayıcılar aynı-origin fetch isteklerinde de genelde Origin/Referer gönderir.
// Bu kontrol saldırıyı %100 engellemez (başlıklar taklit edilebilir) ama
// sıradan bot scriptlerinin ve başka sitelerden atılan doğrudan POST'ların
// büyük çoğunluğunu eler.
$origin  = $_SERVER["HTTP_ORIGIN"] ?? "";
$referer = $_SERVER["HTTP_REFERER"] ?? "";
$kaynakGecerli = false;
foreach (IZINLI_KAYNAKLAR as $izinli) {
    if (($origin !== "" && str_starts_with($origin, $izinli)) ||
        ($referer !== "" && str_starts_with($referer, $izinli))) {
        $kaynakGecerli = true;
        break;
    }
}
if (!$kaynakGecerli) {
    error_log("mail.php reddedildi — geçersiz kaynak. Origin=" . $origin . " Referer=" . $referer . " IP=" . clientIp());
    respond(false, "Geçersiz istek kaynağı.", 403);
}

// --- İstek boyutu sınırı --------------------------------------------------
$contentLength = (int)($_SERVER["CONTENT_LENGTH"] ?? 0);
if ($contentLength > MAKS_ISTEK_BOYUTU) {
    respond(false, "İstek çok büyük.", 413);
}

// --- Rate limiting ---------------------------------------------------------
$ip = clientIp();
if (!rateLimitIzinVer($ip)) {
    respond(false, "Çok fazla deneme yaptınız. Lütfen birkaç dakika sonra tekrar deneyin.", 429);
}

$raw = file_get_contents("php://input", false, null, 0, MAKS_ISTEK_BOYUTU + 1);
if ($raw !== false && strlen($raw) > MAKS_ISTEK_BOYUTU) {
    respond(false, "İstek çok büyük.", 413);
}
$data = json_decode((string)$raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name    = trim((string)($data["name"] ?? ""));
$phone   = trim((string)($data["phone"] ?? ""));
$email   = trim((string)($data["email"] ?? ""));
$message = trim((string)($data["message"] ?? ""));

// --- Honeypot ---------------------------------------------------------------
// "website" alanı formda görünmez şekilde durur; sadece botlar doldurur.
if (!empty($data["website"] ?? "")) {
    // Botu bilgilendirmeden "başarılı" gibi davran, mail gönderme.
    respond(true, "Mesajınız alındı.");
}

// --- Zamanlama kontrolü ------------------------------------------------------
// Form ne zaman yüklendiyse (ts, milisaniye epoch) frontend'den geliyor.
// Ondan MIN_DOLDURMA_SURESI_SN'den daha kısa sürede gelen gönderimler
// büyük ihtimalle bot/otomasyon kaynaklıdır.
$ts = $data["ts"] ?? null;
if (is_numeric($ts)) {
    $gecenSaniye = (microtime(true) * 1000 - (float)$ts) / 1000;
    if ($gecenSaniye >= 0 && $gecenSaniye < MIN_DOLDURMA_SURESI_SN) {
        respond(true, "Mesajınız alındı.");
    }
}

if ($name === "" || $email === "" || $message === "") {
    respond(false, "Lütfen zorunlu alanları (Ad Soyad, E-posta, Mesaj) doldurun.", 422);
}

if (mb_strlen($name) > 120 || mb_strlen($message) > 5000 || mb_strlen($phone) > 40) {
    respond(false, "Girdiğiniz bilgiler çok uzun.", 422);
}

foreach ([$name, $phone, $email] as $field) {
    if (preg_match("/[\r\n]/", $field)) {
        respond(false, "Geçersiz karakterler tespit edildi.", 422);
    }
}

// --- Kontrol karakteri kontrolü: tüm alanlar. Null byte ve diğer görünmez
// kontrol karakterleri normal bir formda asla olmamalı; varsa doğrudan
// reddet. ---------------------------------------------------------------
foreach (["name" => $name, "phone" => $phone, "email" => $email, "message" => $message] as $alanAdi => $alanDegeri) {
    if (kontrolKarakteriIcerirMi($alanDegeri)) {
        error_log("mail.php reddedildi — kontrol karakteri tespit edildi. Alan={$alanAdi} IP=" . clientIp());
        respond(false, "Girdiğiniz bilgilerde geçersiz karakterler tespit edildi.", 422);
    }
}

// --- Whitelist doğrulama: her alan yalnızca kendi izinli karakter
// kümesinden oluşmalı. Bu, ana savunma katmanıdır — HTML/XML/PHP/JS/SQL/
// şablon/komut enjeksiyonunun ihtiyaç duyduğu karakterler (< > { } $ ` \
// [ ] | ^ ~ vb.) hiçbir alanda YOK, dolayısıyla bu karakterlerden biri
// geçerse -bilinen bir saldırı kalıbına uysun ya da uymasın- form
// otomatik olarak reddedilir. --------------------------------------------
if (!preg_match(AD_SOYAD_REGEX, $name)) {
    respond(false, "Ad Soyad alanı yalnızca harf, boşluk, tire ve kesme işareti içerebilir.", 422);
}

if ($phone !== "" && !preg_match(TELEFON_REGEX, $phone)) {
    respond(false, "Geçerli bir telefon numarası girin (yalnızca rakam, boşluk, +, ( ) ve - kullanılabilir).", 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match(EPOSTA_REGEX, $email)) {
    respond(false, "Geçerli bir e-posta adresi girin.", 422);
}

if (!preg_match(MESAJ_REGEX, $message)) {
    respond(false, "Mesaj alanında izin verilmeyen karakterler tespit edildi (örn. < > { } $ ` \\ [ ] gibi kod karakterleri kullanılamaz).", 422);
}

// --- Bilinen saldırı kalıpları (blacklist): whitelist'e EK ikinci bir
// katman. Whitelist zaten kod karakterlerini elediği için bu adım normalde
// tetiklenmez; yine de savunma derinliği için bırakılmıştır (ör. yalnızca
// harflerden oluşan "select password from users" gibi anahtar kelime
// tabanlı denemeleri de yakalar). ----------------------------------------
foreach (["name" => $name, "phone" => $phone, "email" => $email, "message" => $message] as $alanAdi => $alanDegeri) {
    if ($alanDegeri !== "" && injectionIcerirMi($alanDegeri)) {
        error_log("mail.php reddedildi — injection tespit edildi. Alan={$alanAdi} IP=" . clientIp());
        respond(false, "Girdiğiniz bilgilerde izin verilmeyen karakterler/kod tespit edildi. Lütfen sadece normal metin girin.", 422);
    }
}

// --- Ek katman kontrolü: JS'den taşınan detectXssAndSqlInjection() ile son
// bir kez daha tara. Whitelist zaten geçtiyse bu normalde hiç tetiklenmez;
// savunma derinliği için üçüncü bir bağımsız katman olarak bırakıldı. ------
foreach (["name" => $name, "phone" => $phone, "message" => $message] as $alanAdi => $alanDegeri) {
    if ($alanDegeri !== "" && detectXssAndSqlInjection($alanDegeri)) {
        error_log("mail.php reddedildi — ek katman (JS->PHP) tespiti. Alan={$alanAdi} IP=" . clientIp());
        respond(false, "Girdiğiniz bilgilerde izin verilmeyen karakterler/kod tespit edildi. Lütfen sadece normal metin girin.", 422);
    }
}
if (!emailCheck($email)) {
    respond(false, "Geçerli bir e-posta adresi girin.", 422);
}

$safeName    = htmlspecialchars($name, ENT_QUOTES, "UTF-8");
$safePhone   = htmlspecialchars($phone !== "" ? $phone : "-", ENT_QUOTES, "UTF-8");
$safeEmail   = htmlspecialchars($email, ENT_QUOTES, "UTF-8");
$safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, "UTF-8"));

$subject = "Web sitesi iletişim formu — " . $name;

$body = <<<HTML
<!DOCTYPE html>
<html lang="tr">
<body style="font-family: Arial, sans-serif; color:#111; line-height:1.6;">
  <h2 style="margin-bottom:4px;">Yeni İletişim Formu Mesajı</h2>
  <p style="color:#666; margin-top:0;">{$safeName}, web sitesi üzerinden size ulaşmak istedi.</p>
  <table cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
    <tr><td style="font-weight:bold;">Ad Soyad:</td><td>{$safeName}</td></tr>
    <tr><td style="font-weight:bold;">E-posta:</td><td>{$safeEmail}</td></tr>
    <tr><td style="font-weight:bold;">Telefon:</td><td>{$safePhone}</td></tr>
  </table>
  <p style="font-weight:bold; margin-bottom:2px;">Mesaj:</p>
  <p>{$safeMessage}</p>
</body>
</html>
HTML;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username    = SMTP_USER;
    $mail->Password    = SMTP_PASS;
    $mail->SMTPSecure  = SMTP_SECURE;
    $mail->Port        = SMTP_PORT;
    $mail->CharSet     = "UTF-8";
    $mail->Timeout       = 12;
    $mail->SMTPKeepAlive = false;

    if (DEBUG_MODU) {
        $mail->SMTPDebug   = 2;
        $mail->Debugoutput = function ($str, $level) {
            error_log("mail.php SMTP: " . trim($str));
        };
    }

    $mail->setFrom(GONDEREN_EPOSTA, SITE_ADI);
    $mail->addAddress(ALICI_EPOSTA);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = "Ad Soyad: {$name}\nE-posta: {$email}\nTelefon: " . ($phone ?: "-") . "\n\nMesaj:\n{$message}";

    $mail->send();
    respond(true, "Mesajınız başarıyla gönderildi.");
} catch (Exception $e) {
    $hataMesaji = $mail->ErrorInfo ?: $e->getMessage();
    error_log("mail.php PHPMailer (SES) gönderim BAŞARISIZ — " . $hataMesaji);

    $kullaniciMesaji = "Mesaj gönderilemedi. Lütfen daha sonra tekrar deneyin ya da bizi telefonla arayın.";
    if (DEBUG_MODU) {
        $kullaniciMesaji .= " [DEBUG: " . $hataMesaji . "]";
    }
    respond(false, $kullaniciMesaji, 500);
}
