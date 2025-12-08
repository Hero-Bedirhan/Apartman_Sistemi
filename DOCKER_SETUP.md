# Docker Kurulum Kılavuzu

Bu kılavuz, Apartman Sistemi uygulamasını Docker kullanarak kurmak ve çalıştırmak için adım adım talimatlar içerir.

## 📋 Gereksinimler

- Docker Desktop (Windows/Mac) veya Docker Engine (Linux)
- Docker Compose
- 4GB RAM
- Disk alanı: 2GB

## 🚀 Hızlı Başlangıç

### 1. `.env` Dosyasını Oluşturun

```bash
cp .env.example .env
```

İsteğe bağlı olarak `.env` dosyasını düzenleyin:

```bash
DB_DATABASE=apartman_sistemi
DB_USERNAME=apartman_user
DB_PASSWORD=Apartman@2024Sec
DB_ROOT_PASSWORD=root_password
APP_URL=http://localhost
```

### 2. Docker Konteynerlerini Başlatın

```bash
docker-compose up -d
```

Bu komut şu hizmetleri başlatır:
- **Web Uygulaması** (PHP Apache) - http://localhost
- **MySQL Database** - localhost:3306
- **phpMyAdmin** - http://localhost:8080

### 3. Veritabanının Hazırlanmasını Kontrol Edin

```bash
docker-compose logs mysql
```

"MySQL is up and ready" mesajını görene kadar bekleyin.

### 4. Uygulamaya Erişim

```
Web Uygulaması: http://localhost
phpMyAdmin:     http://localhost:8080
```

## 🔑 Varsayılan Giriş Bilgileri

| Rol | E-posta | Şifre |
|-----|---------|-------|
| Admin | admin@site.com | admin123 |
| Personel | personel@site.com | personel123 |
| Sakin | ahmet@site.com | sakin123 |

**phpMyAdmin Giriş:**
- Kullanıcı: `apartman_user`
- Şifre: `Apartman@2024Sec`

## 📦 Hizmetler Açıklaması

### App (Web Uygulaması)
- PHP 8.2 Apache
- Tüm gerekli PHP extensions
- Mod_rewrite etkinleştirilmiş
- Port: 80

### MySQL
- MySQL 8.0
- UTF8MB4 encoding
- Otomatik veritabanı başlatma
- Port: 3306
- Veri kalıcılığı: `mysql_data` volume

### phpMyAdmin
- Veritabanı yönetimi aracı
- Port: 8080
- Opsiyonel hizmet

## 🛠️ Yaygın Komutlar

### Konteynerları Başlatma
```bash
docker-compose up -d
```

### Konteynerları Durdurma
```bash
docker-compose down
```

### Günlükleri Görüntüleme
```bash
# Tüm hizmetler
docker-compose logs -f

# Belirli hizmet
docker-compose logs -f app
docker-compose logs -f mysql
```

### Veritabanına Bağlanma
```bash
# MySQL CLI
docker-compose exec mysql mysql -u apartman_user -p apartman_sistemi

# Bash shell
docker-compose exec app bash
```

### Veritabanını Sıfırlama
```bash
docker-compose down -v
docker-compose up -d
```

### Container'ı Yeniden Başlatma
```bash
docker-compose restart app
```

## 📁 Volume Yapısı

```
Konteyner İçi:              Host Makinesi:
/var/www/html          ←→  ./
/var/lib/mysql         ←→  ./mysql_data
```

## 🔄 Geliştirme vs Üretim

### Geliştirme (Development)
```bash
docker-compose up -d
```

### Üretim (Production)
```bash
docker-compose -f docker-compose.prod.yml up -d
```

## ⚠️ Sorun Giderme

### MySQL bağlantı hatası
```bash
# MySQL'in hazır olup olmadığını kontrol edin
docker-compose logs mysql

# Bekleme süresi ayarını artırın
docker-compose up -d mysql
sleep 10
docker-compose up -d app
```

### Dosya izin sorunları
```bash
docker-compose exec app chmod -R 755 public/uploads
docker-compose exec app chmod -R 755 storage
```

### Konteyner'de PHP hatası
```bash
docker-compose exec app php -v
docker-compose exec app php -m
```

### Veritabanını temizleme
```bash
docker-compose down -v
docker volume prune
docker-compose up -d
```

## 🔒 Üretim için Güvenlik İpuçları

1. **`.env` dosyasını güvenli tutun**
   ```bash
   chmod 600 .env
   ```

2. **Güvenli şifreler kullanın**
   ```bash
   # .env dosyasında
   DB_PASSWORD=UzunVeGüvenliSifre123!@#
   DB_ROOT_PASSWORD=YoneticiSifresi456!@#
   ```

3. **phpMyAdmin'i devre dışı bırakın (üretim)**
   - `docker-compose.yml`'den phpmyadmin hizmetini kaldırın

4. **HTTPS yapılandırın**
   - Nginx reverse proxy veya Let's Encrypt kullanın

5. **Yedekleme yapın**
   ```bash
   docker-compose exec mysql mysqldump -u apartman_user -p apartman_sistemi > backup.sql
   ```

## 📊 Veritabanı Yedekleme

### Yedekleme Alma
```bash
docker-compose exec mysql mysqldump -u apartman_user -p apartman_sistemi > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Yedekten Geri Yükleme
```bash
docker-compose exec -T mysql mysql -u apartman_user -p apartman_sistemi < backup.sql
```

## 🎯 Dockerfile Açıklaması

**Dockerfile** (Geliştirme):
- PHP 8.2 Apache
- Gerekli PHP extensions
- Mod_rewrite ve headers modules
- Sıcak yükleme desteği (hot-reload)

## 📝 Notlar

- Konteynerler `apartman_network` isimli özel bir ağda çalışırlar
- MySQL verileri `mysql_data` volume'de kalıcı olarak saklanır
- `.dockerignore` dosyası gereksiz dosyaları kopyalamaktan engeller
- Uygulama veritabanı otomatik olarak ilk başlatmada oluşturulur

## 🆘 Destek

Sorularınız için:
1. Docker logs kontrol edin
2. `.env` dosyasını doğrulayın
3. Docker Desktop'ı yeniden başlatmayı deneyin
4. Container'ları temizleyin: `docker-compose down -v && docker-compose up -d`

