# Apartman Yönetim Sistemi - Yeni Veritabanı Kurulumu

## 🎉 Tamamlandı!

Tüm veritabanı dosyaları temizlendi ve **UTF-8 Türkçe karakter desteği** ile yeniden oluşturuldu.

---

## 📋 Yapılan İşlemler

### 1. ✅ Eski Dosyalar Temizlendi
- `database/migrations/*` - Eski migration dosyaları silindi
- `database/seeders/*` - Eski seed dosyaları silindi
- `database/fix_charset.sql` - Karakter seti düzeltme dosyası silindi
- `database/fix_turkish_data.sql` - Türkçe veri düzeltme dosyası silindi

### 2. ✅ Yeni Veritabanı Dosyaları Oluşturuldu

#### Migration Dosyası
**Dosya:** `database/migrations/001_create_tables.sql`
- Tüm tablolar `utf8mb4_unicode_ci` collation ile oluşturuldu
- 8 ana tablo:
  - `blocks` - Bloklar (A Blok, B Blok, C Blok)
  - `apartments` - Daireler
  - `users` - Kullanıcılar (Admin, Personel, Sakin)
  - `occupancies` - Daire-Sakin ilişkileri
  - `categories` - Talep/Duyuru kategorileri
  - `tickets` - Sakin talepleri
  - `announcements` - Duyurular
  - `notifications` - Bildirimler

#### Seed Dosyası
**Dosya:** `database/seeders/001_seed_data.sql`
- 3 Blok (A, B, C)
- 14 Daire
- 12 Kullanıcı (1 Admin, 2 Personel, 9 Sakin)
- 9 Oturum kaydı
- 13 Kategori (8 Talep + 5 Duyuru)
- 7 Talep
- 6 Duyuru
- 8 Bildirim

**Tüm veriler Türkçe karakterler ile:**
- ı, ğ, ü, ş, ö, ç harfleri
- Türkçe kelimeler ve cümleler
- Türkçe durum değerleri (beklemede, tamamlandı, vb.)

### 3. ✅ Docker Yapılandırması Güncellendi

#### docker-compose.yml
```yaml
MySQL Komutları:
- --character-set-server=utf8mb4
- --collation-server=utf8mb4_unicode_ci
- --skip-character-set-client-handshake
- --init-connect='SET NAMES utf8mb4'

Veritabanı Adı: apartman_db (apartman_sistemi → apartman_db)
```

#### docker/mysql-init/init.sql
```sql
- CREATE DATABASE apartman_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci
- SET NAMES utf8mb4
- SET CHARACTER SET utf8mb4
- character_set_connection=utf8mb4
```

### 4. ✅ PHP Yapılandırması Güncellendi

#### config/database.php
- Varsayılan veritabanı adı: `apartman_db`
- charset: `utf8mb4`
- collation: `utf8mb4_unicode_ci`

#### app/Database.php
- PDO bağlantısı zaten UTF-8 desteği ile yapılandırılmış
- Tüm SQL sorguları için UTF-8 ayarları aktif

---

## 🔐 Giriş Bilgileri

### Test Kullanıcıları
**Şifre (Hepsi için):** `password123`

| Rol | E-posta | İsim |
|-----|---------|------|
| **Admin** | admin@apartman.com | Ahmet Yılmaz |
| **Personel** | personel@apartman.com | Mehmet Kaya |
| **Personel** | ayse.demir@apartman.com | Ayşe Demir |
| **Sakin** | fatma.ozturk@email.com | Fatma Öztürk |
| **Sakin** | mustafa.sahin@email.com | Mustafa Şahin |

---

## 🚀 Sistem Başlatma

### Container'ları Başlat
```bash
docker compose up -d
```

### Durumu Kontrol Et
```bash
docker compose ps
```

### Logları İzle
```bash
docker logs apartman_mysql -f
docker logs apartman_app -f
```

---

## 🌐 Erişim Linkleri

- **Web Uygulaması:** http://localhost:8888
- **phpMyAdmin:** http://localhost:8000
- **MySQL Portu:** localhost:3307

### phpMyAdmin Giriş
- **Sunucu:** mysql
- **Kullanıcı:** apartman_user
- **Şifre:** Apartman@2024Sec

---

## ✅ Doğrulama Test Sonuçları

### Veritabanı Karakter Seti
```sql
Veritabanı: utf8mb4 / utf8mb4_unicode_ci ✅
Tüm Tablolar: utf8mb4_unicode_ci ✅
```

### Türkçe Karakter Testi
```sql
✅ "A Blok - Ana blok - 10 katlı"
✅ "İkinci blok - 8 katlı"
✅ "Üçüncü blok - 12 katlı"
✅ "Ahmet Yılmaz"
✅ "Ayşe Demir"
✅ "Fatma Öztürk"
✅ "Mutfak Musluğu Damlatıyor"
✅ "Salon Elektrik Prizleri Çalışmıyor"
✅ "Yeni Yönetim Dönemi Başladı"
✅ "Aidat Ödemeleri Hakkında"
```

Tüm Türkçe karakterler (ı, ğ, ü, ş, ö, ç) düzgün çalışıyor! ✅

---

## 📊 Veritabanı İstatistikleri

- **Toplam Tablo:** 8
- **Toplam Blok:** 3
- **Toplam Daire:** 14
- **Toplam Kullanıcı:** 12
- **Toplam Talep:** 7
- **Toplam Duyuru:** 6
- **Toplam Bildirim:** 8

---

## 🔧 Sorun Giderme

### Veritabanını Sıfırla
```bash
# Container'ları ve volume'leri sil
docker compose down -v

# Yeniden başlat
docker compose up -d
```

### MySQL Veritabanını Kontrol Et
```bash
docker exec -it apartman_mysql mysql -uroot -proot_password -e "USE apartman_db; SHOW TABLES;"
```

### Türkçe Karakterleri Test Et
```bash
docker exec -it apartman_mysql mysql -uroot -proot_password -e "USE apartman_db; SELECT * FROM blocks;"
```

---

## 📝 Notlar

1. ✅ **Karakter Seti:** Tüm sistem UTF-8 (utf8mb4) ile çalışıyor
2. ✅ **Türkçe Destek:** Tam Türkçe karakter desteği aktif
3. ✅ **Temiz Başlangıç:** Eski veriler tamamen temizlendi
4. ✅ **Örnek Veriler:** Gerçekçi Türkçe örnek veriler yüklendi
5. ✅ **Docker Yapılandırması:** MySQL ve PHP UTF-8 için optimize edildi

---

## 🎯 Sonraki Adımlar

1. Tarayıcıdan http://localhost:8888 adresine gidin
2. `admin@apartman.com` / `password123` ile giriş yapın
3. Sistemi test edin
4. Türkçe karakterlerin her yerde düzgün göründğünü doğrulayın

---

**Tarih:** 7 Aralık 2025
**Durum:** ✅ Başarıyla Tamamlandı
