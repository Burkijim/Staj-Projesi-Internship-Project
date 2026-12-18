# Dukasim Admin Panel — Kurulum

Bu klasörü, ana sitenin `mail.php` ile aynı hosting'inde `/admin/` şeklinde
(ör. `dukasim.com.tr/admin/`) yayına al.

## Veritabanı hakkında
Bu panel **SQLite** kullanıyor — yani cPanel'de ayrı bir MySQL veritabanı
oluşturman/yetkin olması gerekmiyor. Tüm veri, `admin/data/database.sqlite`
adında tek bir dosyada tutuluyor, PHP bu dosyayı kendi başına oluşturuyor.
Tek gereksinim: `data` klasörünün PHP tarafından yazılabilir olması —
standart hosting'lerde bu zaten varsayılan olarak öyledir, ekstra bir şey
yapmana gerek yok.

## 1. Kurulumu çalıştır
Dosyaları yükledikten sonra tarayıcıda `siteadresi.com/admin/install.php`
adresine git. Bu sayfa:
- Gerekli tabloları otomatik oluşturur
- İlk admin hesabını (ad, e-posta, şifre) oluşturmanı sağlar

**Hesabı oluşturduktan hemen sonra `install.php` dosyasını sunucudan sil.**
(İkinci kez çalıştırılmaya karşı zaten kilitli ama yine de silinmeli.)

## 2. ⚠️ ÇOK ÖNEMLİ — Veritabanı dosyasını test et
`data/database.sqlite` dosyası şifre hash'leri dahil tüm veriyi içeriyor ve
`data/.htaccess` ile dışarıdan erişime kapatılmış durumda. **Ama bunu
mutlaka kendin doğrulamalısın:**

Tarayıcıda şu adrese git: `siteadresi.com/admin/data/database.sqlite`

- ✅ Doğru sonuç: "403 Forbidden" hatası veya sayfanın hiç açılmaması
- ❌ Yanlış sonuç: dosyanın indirilmesi veya bozuk karakterlerin ekranda
  görünmesi — bu durumda **hemen bana haber ver**, hosting'in `.htaccess`
  dosyalarını desteklemiyor olabilir (bazı ucuz/nginx tabanlı hostinglerde
  olur) ve farklı bir güvenlik önlemi kurmamız gerekir.

## 3. Giriş yap
`siteadresi.com/admin/login.php` üzerinden az önce oluşturduğun e-posta/şifre
ile giriş yap.

## Neler var?
- **Haberler** (`index.php`) — haber listesi, ekleme/düzenleme/silme
- **Ortak Markalar** (`partners.php`) — logo ekleme/düzenleme/silme, sıra
  numarasıyla gösterim sırası belirleme (şeffaf PNG önerilir)
- **Blog** (`blog.php`) — yazı ekleme/düzenleme/silme, kategori etiketi,
  okuma süresi boş bırakılırsa içerik uzunluğuna göre otomatik hesaplanır
- **Kullanıcılar** (`users.php`) — yeni ekip üyesi ekleme (sadece giriş
  yapmış adminler ekleyebilir, herkese açık kayıt yok)
- Giriş ekranı: 5 başarısız denemeden sonra 15 dakika kilitlenir
- Görseller yüklenirken otomatik olarak yeniden işlenir (GD ile), bu da
  dosyaya gizlenmiş zararlı kod riskini ortadan kaldırır
- Tüm formlarda CSRF koruması var
- Tüm veritabanı sorguları prepared statement kullanıyor (SQL injection'a
  karşı)

## Sunucu gereksinimleri
Neredeyse tüm hosting'lerde bunlar zaten hazır gelir, yine de kontrol etmek
istersen cPanel > "Select PHP Version" > Extensions kısmında şunlar açık
olmalı: `pdo_sqlite`, `gd`, `mbstring`. Kapalıysa hosting firmandan açmasını
isteyebilirsin (ücretsiz bir ayar değişikliğidir).

## Sırada ne var?
Artık haberler, ortak markalar ve blog admin panelinden yönetiliyor **ve
siteye bağlandı** — bkz. aşağıdaki "Siteye bağlama" bölümü.

## Siteye bağlama (canlı veri)
Bu güncellemeyle birlikte üç yeni/değişen parça var:

1. **`api/content.php`** — herkese açık, sadece YAYINDA olan içeriği JSON
   olarak dönen tek bir uç nokta. Bunu site kök dizinine (`index.html`,
   `mail.php` ile aynı seviyeye) `api/` klasörü olarak yükle.
2. **`style/script.js`** — güncellendi. Artık sayfa açılır açılmaz önce
   mevcut (sabit) içerikle anında görünür, sonra arka planda
   `api/content.php`'den admin panelindeki güncel veriyi çekip haberler,
   ortak markalar ve blog bölümlerini sessizce günceller. Admin panelinde
   henüz hiç veri yoksa (yeni kurulum), sabit içerik olduğu gibi kalmaya
   devam eder — site asla boşalmaz.
3. **`style/style.css`** — haberler bölümünde henüz hiç haber yokken
   gösterilen küçük bir bilgi metni stili eklendi.

**Yükleme:** `api/` klasörünü site köküne, `script.js` ve `style.css`'i
mevcut `style/` klasörünün içine (üzerine yazarak) yükle. `admin/`
klasörünü daha önce olduğu gibi aynı yerde bırak — `api/content.php`,
`admin/includes/db.php`'yi kullanarak aynı SQLite veritabanını okuyor,
ekstra bir bağlantı ayarı gerekmiyor.

Test etmek için: admin panelden bir haber/marka/blog yazısı ekle
(durumu **Yayında** yap), sonra siteyi yenile — birkaç saniye içinde
görünmesi gerekir.
