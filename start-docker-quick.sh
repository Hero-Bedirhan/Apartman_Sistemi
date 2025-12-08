#!/bin/bash

# Apartman Sistemi Docker - Hızlı Başlatma Betiği

echo "=========================================="
echo "Apartman Sistemi Docker Başlatıcı"
echo "=========================================="
echo ""

# Bulunduğumuz dizine git
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
cd "$SCRIPT_DIR"

# Konteynerları başlat
echo "🐳 Docker konteynerları başlatılıyor..."
docker-compose up -d

# Biraz bekle
sleep 3

# Durumu kontrol et
echo ""
echo "📊 Konteyner Durumu:"
docker-compose ps

echo ""
echo "=========================================="
echo "✅ Sistem Aktif!"
echo "=========================================="
echo ""
echo "🌐 Erişim Adresleri:"
echo "  • Web Uygulaması: http://localhost:8888"
echo "  • phpMyAdmin:     http://localhost:8000"
echo "  • MySQL Port:     localhost:3307"
echo ""
echo "📝 Logları izlemek için:"
echo "  docker-compose logs -f"
echo ""
echo "🛑 Konteynerları durdurmak için:"
echo "  docker-compose down"
echo ""
echo "=========================================="
