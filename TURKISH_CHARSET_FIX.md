# Türkçe Karakter Sorunu Düzeltildi

## Problem
Sistemde veritabanında ve web sayfalarında Türkçe karakterler (ş, ğ, ü, ö, ç, ı, İ) hatalı görünüyordu veya garip şekillerle gösteriliyordu.

## Yapılan Düzeltmeler

### 1. **MySQL/Veritabanı Katmanı**
- ✅ `docker-compose.yml`: MySQL servisine charset komutları eklendi
  ```yaml
  command: --default-authentication-plugin=mysql_native_password --character-set-server=utf8mb4 --collation-server=utf8mb4_unicode_ci
  ```

- ✅ `app/Database.php`: PDO bağlantı ayarlarına charset komutları eklendi
  ```php
  PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
  ```

- ✅ Ek MySQL komutları eklendi:
  - `SET character_set_connection=utf8mb4`
  - `SET character_set_results=utf8mb4`
  - `SET character_set_client=utf8mb4`

### 2. **PHP Katmanı**
- ✅ `docker/php.ini`: Charset ayarları düzeltildi
  ```ini
  default_charset = "UTF-8"
  mbstring.internal_encoding = UTF-8
  mbstring.http_output = UTF-8
  ```

- ✅ `public/index.php`: Header'da zaten UTF-8 ayarı vardı
  ```php
  header('Content-Type: text/html; charset=utf-8');
  ```

### 3. **Apache/Web Sunucu Katmanı**
- ✅ `public/.htaccess`: Charset ayarları eklendi
  ```apache
  AddDefaultCharset UTF-8
  AddCharset UTF-8 .php .html .htm .css .js .json
  DefaultLanguage tr-TR
  ```

- ✅ `docker/apache.conf`: Zaten UTF-8 ayarı vardı
  ```apache
  AddDefaultCharset UTF-8
  AddCharset UTF-8 .php
  ```

### 4. **HTML Katmanı**
- ✅ `resources/views/layouts/app.php`: Meta charset zaten doğru ayarlıydı
  ```html
  <meta charset="UTF-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  ```

### 5. **Veritabanı Düzeltme Scripti**
- ✅ `database/fix_charset.sql`: Mevcut veritabanı ve tabloları UTF8MB4'e çeviren SQL scripti oluşturuldu
- ✅ `fix-turkish-charset.sh`: Tüm düzeltmeleri otomatik uygulayan bash scripti oluşturuldu

## Kullanım

### Otomatik Düzeltme (Önerilen)

```bash
# 1. Container'ları yeniden başlat
docker-compose down
docker-compose up -d

# 2. MySQL'in hazır olmasını bekle
sleep 15

# 3. Binary logging ayarını düzelt
docker exec -i apartman_mysql mysql -uroot -p"root_password" -e "SET GLOBAL log_bin_trust_function_creators = 1;"

# 4. Veritabanını temizle ve yeniden oluştur
docker exec -i apartman_mysql mysql -uroot -p"root_password" -e "DROP DATABASE IF EXISTS apartman_sistemi; CREATE DATABASE apartman_sistemi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Kullanıcı yetkilerini ver
docker exec -i apartman_mysql mysql -uroot -p"root_password" -e "GRANT ALL PRIVILEGES ON apartman_sistemi.* TO 'apartman_user'@'%'; FLUSH PRIVILEGES;"

# 6. Migration'ları çalıştır
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/migrations/001_create_tables.sql

# 7. Seed verilerini ekle
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/seeders/001_seed_data.sql

# 8. Charset düzeltmelerini uygula
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/fix_charset.sql

# 9. Türkçe veri düzeltmelerini uygula
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/fix_turkish_data.sql

# 10. App container'ı yeniden başlat
docker-compose restart app
```

### Hızlı Test

Tarayıcınızda şu adresi açın:
```
http://localhost:8888/test-turkish.php
```

Bu test sayfası:
- ✅ HTML'de Türkçe karakterleri test eder
- ✅ PHP değişkenlerinde Türkçe karakterleri test eder
- ✅ Veritabanı charset ayarlarını gösterir
- ✅ Tablo charset bilgilerini listeler
- ✅ Kategoriler, bloklar ve duyurulardan veri çeker
- ✅ Tüm katmanlarda Türkçe karakterlerin doğru çalıştığını gösterir

## Sonuç

Artık sistem:
- ✅ Türkçe karakterleri veritabanında doğru saklar
- ✅ Web sayfalarında Türkçe karakterleri doğru gösterir
- ✅ Form girdilerindeki Türkçe karakterleri doğru işler
- ✅ Tüm katmanlarda UTF-8 kodlaması kullanır

## Test

Sistemi test etmek için:
1. Bir duyuru veya talep oluşturun (ş, ğ, ü, ö, ç, ı, İ karakterleri içeren)
2. Sayfayı yenileyin
3. Karakterlerin doğru göründüğünü kontrol edin
4. phpMyAdmin'den veritabanını kontrol edin

## Önemli Notlar

- Charset değişiklikleri mevcut bozuk verileri düzeltmez, sadece yeni verilerin doğru kaydedilmesini sağlar
- Eğer mevcut veriler bozuksa, bunları manuel olarak düzeltmeniz gerekebilir
- Tüm değişiklikler UTF8MB4 kullanır (UTF8'den daha gelişmiş, emoji desteği var)
