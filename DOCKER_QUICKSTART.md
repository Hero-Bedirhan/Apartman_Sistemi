# 🐳 Docker Tabanlı Apartman Sistemi - Hızlı Başlangıç

## ⚡ 30 Saniyede Başlayın

### 1. Tek Komutla Başlat
```bash
# Geliştirme ortamı
bash start-docker.sh

# veya Docker Compose direkt
docker-compose up -d
```

### 2. Uygulamaya Erişin
- **Web**: http://localhost
- **Database UI**: http://localhost:8080 (phpMyAdmin)

### 3. Giriş Yap
```
E-posta: admin@site.com
Şifre:   admin123
```

---

## 📚 Kullanışlı Komutlar

| Komut | Açıklama |
|-------|----------|
| `make up` | Container'ları başlat |
| `make down` | Container'ları durdur |
| `make logs` | Günlükleri canlı izle |
| `make shell` | PHP container'ında bash |
| `make db-shell` | MySQL shell açı |
| `make backup` | Veritabanı yedeği al |
| `make prod` | Üretim ortamında başlat |

---

## 🔍 Sorun Giderme

### MySQL bağlanamıyor?
```bash
# MySQL'in durumunu kontrol et
docker-compose logs mysql

# 10 saniye bekle ve tekrar dene
docker-compose down && sleep 10 && docker-compose up -d
```

### Dosya izin hatası?
```bash
docker-compose exec app chmod -R 755 public/uploads storage
```

### Veritabanını sıfırla
```bash
docker-compose down -v
docker-compose up -d
# 15 saniye bekle...
```

---

## 📖 Detaylı Rehberler
- **Kurulum ve Yapılandırma**: `DOCKER_SETUP.md`
- **Orijinal README**: `README.md`

---

## 🎯 Mimari

```
┌─────────────────────────────────────────┐
│           Docker Compose                │
├─────────────┬───────────────┬───────────┤
│   PHP App   │   MySQL DB    │ phpMyAdmin│
│  (Port 80)  │  (Port 3306)  │ (8080)    │
└─────────────┴───────────────┴───────────┘
     ↓               ↓
  Volume        mysql_data
```

---

## ✅ Kontrol Listesi
- [ ] Docker Desktop yüklü?
- [ ] Repository klonlanmış?
- [ ] `docker-compose up -d` komutu çalıştırıldı?
- [ ] http://localhost erişilebiliyor?
- [ ] Admin giriş başarılı?

**Başarılar! 🚀**
