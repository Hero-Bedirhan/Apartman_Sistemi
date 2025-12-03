#!/bin/bash

# Site İstek Şikayet Yönetim Sistemi - Kurulum Scripti

echo "============================================"
echo "Site İstek Şikayet Yönetim Sistemi Kurulumu"
echo "============================================"
echo ""

# Renk tanımları
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# MySQL bilgileri
read -p "MySQL Host (varsayılan: localhost): " DB_HOST
DB_HOST=${DB_HOST:-localhost}

read -p "MySQL Kullanıcı Adı (varsayılan: root): " DB_USER
DB_USER=${DB_USER:-root}

read -sp "MySQL Şifresi: " DB_PASS
echo ""

read -p "Veritabanı Adı (varsayılan: apartman_sistemi): " DB_NAME
DB_NAME=${DB_NAME:-apartman_sistemi}

echo ""
echo -e "${YELLOW}Veritabanı oluşturuluyor...${NC}"

# Veritabanı oluştur
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;" 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Veritabanı oluşturuldu${NC}"
else
    echo -e "${RED}✗ Veritabanı oluşturulamadı${NC}"
    exit 1
fi

# Migration çalıştır
echo -e "${YELLOW}Tablolar oluşturuluyor...${NC}"
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < database/migrations/001_create_tables.sql 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Tablolar oluşturuldu${NC}"
else
    echo -e "${RED}✗ Tablolar oluşturulamadı${NC}"
    exit 1
fi

# Seed çalıştır
echo -e "${YELLOW}Örnek veriler ekleniyor...${NC}"
mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < database/seeders/001_seed_data.sql 2>/dev/null

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Örnek veriler eklendi${NC}"
else
    echo -e "${YELLOW}! Örnek veriler eklenemedi (muhtemelen zaten mevcut)${NC}"
fi

# Config dosyasını oluştur
echo -e "${YELLOW}Veritabanı konfigürasyonu güncelleniyor...${NC}"

cat > config/database.php << EOF
<?php
/**
 * Veritabanı Konfigürasyonu
 */

return [
    'host' => '$DB_HOST',
    'database' => '$DB_NAME',
    'username' => '$DB_USER',
    'password' => '$DB_PASS',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_turkish_ci',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_turkish_ci"
    ]
];
EOF

echo -e "${GREEN}✓ Konfigürasyon güncellendi${NC}"

# Dizin izinleri
echo -e "${YELLOW}Dizin izinleri ayarlanıyor...${NC}"
chmod -R 755 public/uploads 2>/dev/null
chmod -R 755 storage 2>/dev/null
echo -e "${GREEN}✓ Dizin izinleri ayarlandı${NC}"

echo ""
echo "============================================"
echo -e "${GREEN}Kurulum tamamlandı!${NC}"
echo "============================================"
echo ""
echo "Varsayılan giriş bilgileri:"
echo "  Admin:    admin@site.com / admin123"
echo "  Personel: personel@site.com / personel123"
echo "  Sakin:    sakin@site.com / sakin123"
echo ""
echo "Web sunucunuzu public/ klasörüne yönlendirin."
echo ""
