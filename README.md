# Site İstek Şikayet Yönetim Sistemi

Apartman/site sakinlerinin istek ve şikayetlerini yönetmek için geliştirilmiş kapsamlı bir web uygulaması.

## 🏠 Özellikler

### Kullanıcı Rolleri
- **Admin**: Tam yetki, sistem yönetimi, raporlama
- **Personel (Staff)**: Talep işleme, durum güncelleme
- **Sakin (Resident)**: Talep oluşturma, takip etme

### Talep Yönetimi
- Talep oluşturma ve takip
- Kategorilere göre sınıflandırma
- Öncelik belirleme (Düşük, Orta, Yüksek, Acil)
- Durum takibi (Yeni → Atandı → İşlemde → Bekliyor → Çözüldü → Kapatıldı)
- Dosya ekleme
- Yorum ve güncelleme sistemi
- Memnuniyet değerlendirmesi

### Analitik Dashboard
- Talep istatistikleri
- Kategori analizi
- Personel performansı
- SLA takibi
- Blok bazlı analiz
- Isı haritası (saat/gün bazında yoğunluk)

### Diğer
- Duyuru sistemi
- Bildirim sistemi
- Blok ve daire yönetimi
- Kullanıcı yönetimi
- Responsive tasarım

## 🛠 Teknolojiler

- **Backend**: PHP 8.x (Custom MVC Framework)
- **Database**: MySQL 8.x
- **Frontend**: Bootstrap 5.3, Chart.js 4.x
- **Icons**: Font Awesome 6.x

## 📦 Kurulum

### Gereksinimler
- PHP 8.0 veya üzeri
- MySQL 8.0 veya üzeri
- Apache (mod_rewrite aktif) veya Nginx
- PDO PHP Extension

### Adımlar

1. **Dosyaları sunucuya yükleyin**
```bash
git clone [repository-url]
cd Apartman_Sistemi
```

2. **Veritabanı oluşturun**
```bash
mysql -u root -p
CREATE DATABASE apartman_sistemi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. **Migration dosyasını çalıştırın**
```bash
mysql -u root -p apartman_sistemi < database/migrations/001_create_tables.sql
```

4. **Test verilerini yükleyin (opsiyonel)**
```bash
mysql -u root -p apartman_sistemi < database/seeders/001_seed_data.sql
```

5. **Konfigürasyonu güncelleyin**
`config/database.php` dosyasını düzenleyin:
```php
return [
    'host' => 'localhost',
    'database' => 'apartman_sistemi',
    'username' => 'your_username',
    'password' => 'your_password',
];
```

6. **Uploads klasörü izinlerini ayarlayın**
```bash
chmod 755 public/uploads
chmod 755 public/uploads/tickets
```

7. **Web sunucusunu yapılandırın**

Apache için `public` klasörünü document root olarak ayarlayın.

## 🔑 Varsayılan Kullanıcılar

Test verileri yüklendiyse:

| Rol | E-posta | Şifre |
|-----|---------|-------|
| Admin | admin@site.com | admin123 |
| Personel | personel@site.com | personel123 |
| Sakin | ahmet@site.com | sakin123 |

## 📁 Proje Yapısı

```
Apartman_Sistemi/
├── app/
│   ├── Controllers/       # Controller sınıfları
│   ├── Models/           # Model sınıfları
│   ├── Auth.php          # Kimlik doğrulama
│   ├── Database.php      # Veritabanı bağlantısı
│   ├── Router.php        # URL yönlendirme
│   └── Session.php       # Oturum yönetimi
├── config/
│   ├── app.php           # Uygulama ayarları
│   └── database.php      # Veritabanı ayarları
├── database/
│   ├── migrations/       # SQL migration dosyaları
│   └── seeders/          # Test verileri
├── public/
│   ├── assets/           # CSS, JS dosyaları
│   ├── uploads/          # Yüklenen dosyalar
│   ├── .htaccess         # Apache yapılandırması
│   └── index.php         # Giriş noktası
├── resources/
│   └── views/            # View dosyaları
│       ├── admin/        # Admin görünümleri
│       ├── auth/         # Kimlik doğrulama görünümleri
│       ├── layouts/      # Layout şablonları
│       ├── resident/     # Sakin görünümleri
│       └── staff/        # Personel görünümleri
└── README.md
```

## 🔒 Güvenlik

- Parola hashing (bcrypt)
- CSRF koruması
- SQL Injection koruması (PDO prepared statements)
- XSS koruması (htmlspecialchars)
- Güvenlik header'ları

## 📊 Talep Yaşam Döngüsü

```
[Yeni] → [Atandı] → [İşlemde] → [Çözüldü] → [Kapatıldı]
                  ↓         ↑
              [Bekliyor] ───┘
```

## 🤝 Katkıda Bulunma

1. Fork edin
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Commit edin (`git commit -m 'Add amazing feature'`)
4. Push edin (`git push origin feature/amazing-feature`)
5. Pull Request açın

## 📝 Lisans

Bu proje eğitim amaçlı geliştirilmiştir.

## 📧 İletişim

Sorularınız için issue açabilirsiniz.
