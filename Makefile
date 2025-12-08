.PHONY: help up down restart logs shell db-shell build rebuild clean migrate seed test

help:
	@echo "Apartman Sistemi - Docker Komutları"
	@echo "===================================="
	@echo ""
	@echo "make up             - Container'ları başlat"
	@echo "make down           - Container'ları durdur"
	@echo "make restart        - Container'ları yeniden başlat"
	@echo "make logs           - Günlükleri görüntüle"
	@echo "make shell          - App container'ında bash aç"
	@echo "make db-shell       - MySQL shell'ini aç"
	@echo "make build          - Docker image'larını oluştur"
	@echo "make rebuild        - Image'ları yeniden oluştur"
	@echo "make clean          - Tüm container'ları, volume'ları temizle"
	@echo "make migrate        - Veritabanı migration'larını çalıştır"
	@echo "make seed           - Seed verilerini yükle"
	@echo "make backup         - Veritabanı yedeğini al"
	@echo "make prod           - Üretim ortamında başlat"
	@echo ""

up:
	@echo "Container'lar başlatılıyor..."
	docker-compose up -d
	@echo "✓ Container'lar başladı"
	@echo "Web: http://localhost"
	@echo "phpMyAdmin: http://localhost:8080"

down:
	@echo "Container'lar durduruluyor..."
	docker-compose down
	@echo "✓ Container'lar durduruldu"

restart:
	docker-compose restart

logs:
	docker-compose logs -f

shell:
	docker-compose exec app bash

db-shell:
	docker-compose exec mysql mysql -u apartman_user -p

build:
	docker-compose build

rebuild:
	docker-compose build --no-cache

clean:
	docker-compose down -v
	docker system prune -f

migrate:
	@echo "Migration'lar çalıştırılıyor..."
	docker-compose exec -T app mysql -h mysql -u apartman_user -p$${DB_PASSWORD} apartman_sistemi < database/migrations/001_create_tables.sql
	@echo "✓ Migration'lar tamamlandı"

seed:
	@echo "Seed verileri yükleniyor..."
	docker-compose exec -T app mysql -h mysql -u apartman_user -p$${DB_PASSWORD} apartman_sistemi < database/seeders/001_seed_data.sql
	@echo "✓ Seed verileri yüklendi"

backup:
	@echo "Veritabanı yedeğini al..."
	docker-compose exec -T mysql mysqldump -u apartman_user -p$${DB_PASSWORD} apartman_sistemi > backup_$$(date +%Y%m%d_%H%M%S).sql
	@echo "✓ Yedek alındı"

prod:
	docker-compose -f docker-compose.prod.yml up -d

.DEFAULT_GOAL := help
