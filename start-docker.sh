#!/bin/bash

# Site İstek Şikayet Yönetim Sistemi - Docker Başlangıç Scripti

set -e

echo "============================================"
echo "Apartman Sistemi - Docker Başlatıcı"
echo "============================================"
echo ""

# Renk tanımları
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# .env dosyasını kontrol et
if [ ! -f .env ]; then
    echo -e "${YELLOW}ℹ️  .env dosyası bulunamadı. .env.example'den kopyalanıyor...${NC}"
    cp .env.example .env
    echo -e "${GREEN}✓ .env dosyası oluşturuldu${NC}"
    echo -e "${YELLOW}! Lütfen .env dosyasını kontrol edin ve gerekirse düzenleyin${NC}"
    echo ""
fi

# Docker ve Docker Compose'un yüklü olup olmadığını kontrol et
if ! command -v docker &> /dev/null; then
    echo -e "${RED}✗ Docker yüklü değil. Lütfen Docker'ı yükleyin.${NC}"
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo -e "${RED}✗ Docker Compose yüklü değil. Lütfen Docker Compose'ü yükleyin.${NC}"
    exit 1
fi

echo -e "${BLUE}Docker sürümü:${NC}"
docker --version
echo ""

# Önceki container'ları temizle (opsiyonel)
read -p "Önceki container'ları temizle? (e/h): " -n 1 -r
echo
if [[ $REPLY =~ ^[Ee]$ ]]; then
    echo -e "${YELLOW}Container'lar temizleniyor...${NC}"
    docker-compose down
    echo -e "${GREEN}✓ Container'lar temizlendi${NC}"
fi

echo ""
echo -e "${YELLOW}Container'lar başlatılıyor...${NC}"
docker-compose up -d

echo ""
echo -e "${YELLOW}MySQL'in hazırlanması bekleniyor...${NC}"
sleep 10

# MySQL'in hazır olup olmadığını kontrol et
for i in {1..30}; do
    if docker-compose exec -T mysql mysqladmin ping -h127.0.0.1 -u apartman_user -p"$(grep DB_PASSWORD .env | cut -d '=' -f2)" &> /dev/null; then
        echo -e "${GREEN}✓ MySQL hazır${NC}"
        break
    fi
    if [ $i -eq 30 ]; then
        echo -e "${RED}✗ MySQL başlatılamadı${NC}"
        exit 1
    fi
    echo -n "."
    sleep 1
done

echo ""
echo "============================================"
echo -e "${GREEN}Başarıyla başlatıldı!${NC}"
echo "============================================"
echo ""
echo -e "${BLUE}📍 Uygulamaya erişim:${NC}"
echo "  Web:        ${GREEN}http://localhost${NC}"
echo "  phpMyAdmin: ${GREEN}http://localhost:8080${NC}"
echo ""
echo -e "${BLUE}🔑 Varsayılan Giriş Bilgileri:${NC}"
echo "  Admin:    admin@site.com / admin123"
echo "  Personel: personel@site.com / personel123"
echo "  Sakin:    ahmet@site.com / sakin123"
echo ""
echo -e "${BLUE}📖 Faydalı Komutlar:${NC}"
echo "  Günlükleri görüntüle:  docker-compose logs -f"
echo "  Container'ları durdur: docker-compose down"
echo "  Bash erişimi:          docker-compose exec app bash"
echo "  MySQL erişimi:         docker-compose exec mysql mysql -u apartman_user -p"
echo ""
echo -e "${YELLOW}💡 Daha fazla bilgi için DOCKER_SETUP.md dosyasını okuyun${NC}"
echo ""
