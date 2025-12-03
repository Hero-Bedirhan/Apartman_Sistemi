#!/bin/bash

# Site İstek Şikayet Yönetim Sistemi - Başlatma Scripti
# Bu script projeyi otomatik olarak başlatır

# Renk tanımları
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Proje dizini
PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

echo -e "${BLUE}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║  Site İstek Şikayet Yönetim Sistemi - Başlat             ║${NC}"
echo -e "${BLUE}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""

# 1. PHP sunucusu çalışıyor mu kontrol et
echo -e "${YELLOW}→ PHP sunucusu kontrol ediliyor...${NC}"
if lsof -Pi :9000 -sTCP:LISTEN -t >/dev/null 2>&1 ; then
    echo -e "${RED}⚠ Port 9000 zaten kullanımda!${NC}"
    echo -e "${YELLOW}→ Port temizleniyor...${NC}"
    fuser -k 9000/tcp 2>/dev/null
    sleep 1
fi

# 2. MySQL bağlantısını test et
echo -e "${YELLOW}→ MySQL veritabanı bağlantısı test ediliyor...${NC}"
if mysql -u apartman_user -p'Apartman@2024Sec' -e "SELECT 1" >/dev/null 2>&1; then
    echo -e "${GREEN}✓ Veritabanı bağlantısı başarılı${NC}"
else
    echo -e "${RED}✗ Veritabanı bağlantısı başarısız!${NC}"
    echo -e "${RED}Bağlantı bilgileri:${NC}"
    echo "  Host: localhost"
    echo "  Kullanıcı: apartman_user"
    echo "  Veritabanı: apartman_sistemi"
    exit 1
fi

# 3. PHP sunucusunu başlat
echo ""
echo -e "${YELLOW}→ PHP sunucusu başlatılıyor...${NC}"
cd "$PROJECT_DIR/public"
php -S localhost:9000 &
PHP_PID=$!

sleep 2

# 4. Sunucunun çalışıp çalışmadığını kontrol et
if lsof -Pi :9000 -sTCP:LISTEN -t >/dev/null 2>&1 ; then
    echo -e "${GREEN}✓ PHP sunucusu başarıyla çalışıyor (PID: $PHP_PID)${NC}"
else
    echo -e "${RED}✗ PHP sunucusu başlatılamadı!${NC}"
    exit 1
fi

# 5. Tarayıcıyı aç
echo ""
echo -e "${YELLOW}→ Web tarayıcısı açılıyor...${NC}"

# Tarayıcı algıla ve aç
if command -v xdg-open >/dev/null 2>&1; then
    xdg-open "http://localhost:9000" 2>/dev/null &
elif command -v open >/dev/null 2>&1; then
    open "http://localhost:9000" 2>/dev/null &
elif command -v start >/dev/null 2>&1; then
    start "http://localhost:9000" 2>/dev/null &
fi

echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                    ✓ BAŞARILI!                            ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}🌐 Web Adresi:${NC}      http://localhost:9000"
echo -e "${BLUE}📊 Veritabanı:${NC}     apartman_sistemi"
echo -e "${BLUE}👤 Kullanıcı:${NC}      admin@siteyonetim.com"
echo -e "${BLUE}🔐 Şifre:${NC}          admin123"
echo ""
echo -e "${YELLOW}İpucu: Sunucuyu durdurmak için Ctrl+C tuşlarına basın${NC}"
echo ""

# Sunucuyu ön planda tut
wait $PHP_PID
