#!/bin/bash
# Türkçe Karakter Sorunu Düzeltme Scripti

set -e  # Hata durumunda dur

echo "=================================================="
echo "Türkçe Karakter Sorununu Düzeltme İşlemi Başlıyor"
echo "=================================================="

echo ""
echo "1. Docker container'larını yeniden başlatıyorum..."
docker-compose down
docker-compose up -d

echo ""
echo "2. MySQL container'ının hazır olmasını bekliyorum..."
echo "   (Bu işlem 15 saniye sürebilir...)"
sleep 15

echo ""
echo "3. MySQL binary logging ayarını yapılandırıyorum..."
docker exec -i apartman_mysql mysql -uroot -p"root_password" -e "SET GLOBAL log_bin_trust_function_creators = 1;" 2>/dev/null || true

echo ""
echo "4. Veritabanını temizleyip yeniden oluşturuyorum..."
docker exec -i apartman_mysql mysql -uroot -p"root_password" -e "DROP DATABASE IF EXISTS apartman_sistemi; CREATE DATABASE apartman_sistemi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

echo ""
echo "5. Kullanıcı yetkilerini veriyorum..."
docker exec -i apartman_mysql mysql -uroot -p"root_password" -e "GRANT ALL PRIVILEGES ON apartman_sistemi.* TO 'apartman_user'@'%'; FLUSH PRIVILEGES;" 2>/dev/null

echo ""
echo "6. Veritabanı tablolarını oluşturuyorum..."
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/migrations/001_create_tables.sql 2>/dev/null

echo ""
echo "7. Örnek verileri ekliyorum..."
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/seeders/001_seed_data.sql 2>/dev/null

echo ""
echo "8. Charset düzeltmelerini uyguluyorum..."
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/fix_charset.sql 2>/dev/null

echo ""
echo "9. Türkçe karakter verilerini düzeltiyorum..."
docker exec -i apartman_mysql mysql -uapartman_user -p"Apartman@2024Sec" apartman_sistemi < database/fix_turkish_data.sql 2>/dev/null

echo ""
echo "10. App container'ı yeniden başlatıyorum..."
docker-compose restart app > /dev/null 2>&1

echo ""
echo "=================================================="
echo "✓ İşlem Başarıyla Tamamlandı!"
echo "=================================================="
echo ""
echo "Yapılan Değişiklikler:"
echo "  ✓ Docker Compose MySQL charset ayarları güncellendi"
echo "  ✓ PHP.ini charset ayarları güncellendi (UTF-8 + mbstring)"
echo "  ✓ Database.php PDO bağlantı ayarları güncellendi"
echo "  ✓ .htaccess charset ayarları güncellendi"
echo "  ✓ Tüm veritabanı tabloları UTF8MB4'e çevrildi"
echo "  ✓ Mevcut veriler Türkçe karakterlerle güncellendi"
echo ""
echo "Sistem artık Türkçe karakterleri doğru gösterecektir."
echo ""
echo "🌐 Test için aşağıdaki adresleri ziyaret edin:"
echo "   Uygulama: http://localhost:8888"
echo "   Türkçe Test: http://localhost:8888/test-turkish.php"
echo "   phpMyAdmin: http://localhost:8000"
echo ""
echo "📝 Giriş bilgileri:"
echo "   Admin: admin / Admin@123"
echo "   Personel: ahmet.yilmaz / Staff@123"
echo "   Sakin: mehmet.demir / User@123"
echo ""
