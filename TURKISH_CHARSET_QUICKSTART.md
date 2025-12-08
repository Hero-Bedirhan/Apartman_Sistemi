# 🔧 Türkçe Karakter Sorunu - Hızlı Başlangıç

Bu doküman sistemdeki Türkçe karakter sorununu çözmek için adım adım rehberdir.

## 🚨 Problem

Sistemde Türkçe karakterler (ş, ğ, ü, ö, ç, ı, İ) hatalı gösteriliyor veya garip şekillerle (?, Ã¼, Ã§, vb.) görünüyor.

## ✅ Çözüm

### Otomatik Düzeltme (Tavsiye Edilen)

Tek komutla tüm düzeltmeleri yapın:

```bash
./fix-turkish-charset.sh
```

Bu script:
- Docker container'larını yeniden başlatır
- Veritabanını UTF8MB4 ile yeniden oluşturur
- Tüm tabloları düzeltir
- Örnek verileri Türkçe karakterlerle ekler
- Tüm ayarları yapar

### Manuel Adımlar

Eğer manuel yapmak isterseniz:

```bash
# 1. Container'ları durdur ve başlat
docker-compose down
docker-compose up -d
sleep 15

# 2. MySQL ayarlarını yap
docker exec -i apartman_mysql mysql -uroot -p"root_password" \
  -e "SET GLOBAL log_bin_trust_function_creators = 1;"

# 3. Veritabanını yeniden oluştur
docker exec -i apartman_mysql mysql -uroot -p"root_password" \
  -e "DROP DATABASE IF EXISTS apartman_sistemi; 
      CREATE DATABASE apartman_sistemi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Yetkileri ver
docker exec -i apartman_mysql mysql -uroot -p"root_password" \
  -e "GRANT ALL PRIVILEGES ON apartman_sistemi.* TO 'apartman_user'@'%'; 
      FLUSH PRIVILEGES;"

# 5. Migration ve seed
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" \
  apartman_sistemi < database/migrations/001_create_tables.sql

docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" \
  apartman_sistemi < database/seeders/001_seed_data.sql

# 6. Charset düzeltmeleri
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" \
  apartman_sistemi < database/fix_charset.sql

docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" \
  apartman_sistemi < database/fix_turkish_data.sql

# 7. Container'ı yeniden başlat
docker-compose restart app
```

## 🧪 Test

Düzeltmenin çalıştığını test etmek için:

```bash
# Tarayıcıda test sayfasını aç
http://localhost:8888/test-turkish.php
```

Bu sayfa şunları test eder:
- ✅ HTML'de Türkçe karakterler
- ✅ PHP değişkenlerinde Türkçe karakterler
- ✅ Veritabanı charset ayarları
- ✅ Tablolardan Türkçe veri çekme
- ✅ Tüm katmanlarda UTF-8 desteği

## 📋 Yapılan Değişiklikler

### 1. Docker & MySQL
- `docker-compose.yml`: MySQL charset komutları eklendi
- MySQL default charset: `utf8mb4`
- MySQL default collation: `utf8mb4_unicode_ci`

### 2. PHP
- `docker/php.ini`: UTF-8 default charset ayarı
- Deprecated mbstring ayarları kaldırıldı (PHP 8.2+)

### 3. Database Connection
- `app/Database.php`: PDO'ya charset ayarları eklendi
- `PDO::MYSQL_ATTR_INIT_COMMAND` ile SET NAMES utf8mb4
- Ek charset komutları: connection, results, client

### 4. Web Server
- `public/.htaccess`: UTF-8 charset ayarları
- Apache default charset: UTF-8
- Tüm dosya tipleri için UTF-8

### 5. HTML
- `resources/views/layouts/app.php`: Meta charset UTF-8 (zaten vardı)
- `public/index.php`: Content-Type header UTF-8 (zaten vardı)

### 6. Database
- Tüm tablolar: `utf8mb4_unicode_ci` collation
- Veritabanı: `utf8mb4` charset
- Sütunlar: VARCHAR ve TEXT tipleri UTF-8 destekli

## 🔍 Sorun Giderme

### Problem: Yeni veriler düzgün ama eski veriler bozuk

**Çözüm:** Eski veriler charset dönüşümünden önce kaydedilmiş. Ya manuel düzeltin ya da:

```bash
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" \
  apartman_sistemi < database/fix_turkish_data.sql
```

### Problem: phpMyAdmin'de karakterler bozuk görünüyor

**Çözüm:** phpMyAdmin kendi charset ayarlarını kullanıyor. Web sitesinde düzgün görünüyorsa sorun yok.

### Problem: Terminal'de karakterler bozuk

**Çözüm:** Terminal UTF-8 desteklemiyor olabilir. Web üzerinden test edin:
```
http://localhost:8888/test-turkish.php
```

### Problem: Bazı sayfalarda hala bozuk

**Çözüm:** O sayfanın PHP dosyasını kontrol edin:
```php
<?php
header('Content-Type: text/html; charset=utf-8');
// ... kodunuz
```

## 📦 Oluşturulan Dosyalar

- `database/fix_charset.sql` - Tablo charset düzeltmeleri
- `database/fix_turkish_data.sql` - Türkçe veri düzeltmeleri
- `public/test-turkish.php` - Türkçe karakter test sayfası
- `fix-turkish-charset.sh` - Otomatik düzeltme scripti

## 🎯 Sonuç

Artık sistem:
- ✅ Türkçe karakterleri veritabanında doğru saklar
- ✅ Web sayfalarında Türkçe karakterleri doğru gösterir
- ✅ Form girdilerini doğru işler
- ✅ Tüm katmanlarda UTF-8 kullanır
- ✅ Emoji ve özel karakterleri destekler (UTF8MB4)

## 📚 Detaylı Bilgi

Daha fazla detay için:
- `TURKISH_CHARSET_FIX.md` - Detaylı teknik açıklama
- `docker/php.ini` - PHP charset ayarları
- `app/Database.php` - Veritabanı bağlantı ayarları
- `docker-compose.yml` - MySQL charset ayarları

## 🆘 Yardım

Sorun devam ediyorsa:
1. Container loglarını kontrol edin: `docker logs apartman_app`
2. Test sayfasını ziyaret edin: `http://localhost:8888/test-turkish.php`
3. phpMyAdmin'den tablo collation'larını kontrol edin: `http://localhost:8000`
