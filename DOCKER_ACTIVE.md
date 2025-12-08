# 🐳 Apartman Sistemi Docker - Başarıyla Aktif!

## ✅ Durum

Sistem başarıyla Docker ortamında çalışıyor ve tüm servisler aktif.

---

## 📊 Çalışan Konteynerler

| Servis | Resim | Port | Durum |
|--------|-------|------|-------|
| **PHP App** | apartman_sistemi-app | 8888 | ✅ Çalışıyor |
| **MySQL DB** | mysql:8.0 | 3307 | ✅ Hazır |
| **phpMyAdmin** | phpmyadmin:latest | 8000 | ✅ Hazır |

---

## 🌐 Erişim Bilgileri

### Web Uygulaması
- **URL**: http://localhost:8888
- **Durum**: ✅ Yanıt veriyor (HTTP 302 redirect)

### Veritabanı Yönetimi
- **phpMyAdmin URL**: http://localhost:8000
- **Host**: mysql
- **Port**: 3307
- **Kullanıcı**: apartman_user
- **Şifre**: Apartman@2024Sec
- **Root Şifre**: root_password

### Doğrudan Veritabanı Bağlantısı
- **Host**: localhost
- **Port**: 3307
- **Database**: apartman_sistemi
- **Kullanıcı**: apartman_user
- **Şifre**: Apartman@2024Sec

---

## 📋 Yapılan Değişiklikler

### 1. Dockerfile Düzeltmesi
- `mysql-client` → `mariadb-client` (Debian Trixie uyumluluğu)
- Dockerfile ve Dockerfile.prod güncellendi

### 2. Port Ayarlaması
- **PHP App**: 80 → **8888** (Yerel Apache ile çakışma)
- **MySQL**: 3306 → **3307** (Yerel MySQL ile çakışma)  
- **phpMyAdmin**: 8080 → **8000** (Diğer servisler ile çakışma)

### 3. Yerel Servisler Durduruldu
- Apache2: `sudo systemctl stop apache2`
- MySQL: `sudo systemctl stop mysql`

---

## 🚀 Faydalı Komutlar

```bash
# Logları izle
docker-compose logs -f

# PHP konteynerında bash aç
docker-compose exec app bash

# MySQL shell'e bağlan
docker-compose exec mysql mysql -u root -proot_password apartman_sistemi

# Konteynerları durdur
docker-compose down

# Veritabanını sıfırla (uyarı: veriler silinir!)
docker-compose down -v
docker-compose up -d
```

---

## 🔒 Güvenlik Notları

- Üretim ortamında şifreleri `.env` dosyasında değiştirin
- MySQL root şifresi değiştirilmelidir
- phpMyAdmin internete açık kalmamalıdır

---

## ✨ Sonuç

**Sistem tamamen çalışıyor! 🎉**

Tüm konteynerlar başarıyla oluşturuldu ve çalıştırılıyor.
Veritabanı başlatıldı ve web uygulaması yanıt veriyor.
