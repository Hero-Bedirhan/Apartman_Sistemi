-- Apartman Yönetim Sistemi - Başlangıç Verileri
-- Karakter seti: UTF-8 (utf8mb4)
-- Türkçe karakter desteği ile örnek veriler

-- Bloklar
INSERT INTO blocks (name, description) VALUES
('A Blok', 'Ana blok - 10 katlı'),
('B Blok', 'İkinci blok - 8 katlı'),
('C Blok', 'Üçüncü blok - 12 katlı');

-- Daireler
INSERT INTO apartments (block_id, apartment_number, floor, type, area, status) VALUES
-- A Blok Daireleri
(1, '1', 0, '2+1', 85.00, 'dolu'),
(1, '2', 0, '3+1', 120.00, 'dolu'),
(1, '3', 1, '2+1', 85.00, 'dolu'),
(1, '4', 1, '3+1', 120.00, 'boş'),
(1, '5', 2, '2+1', 85.00, 'dolu'),
(1, '6', 2, '3+1', 120.00, 'dolu'),
-- B Blok Daireleri
(2, '1', 0, '1+1', 65.00, 'dolu'),
(2, '2', 0, '2+1', 90.00, 'dolu'),
(2, '3', 1, '1+1', 65.00, 'boş'),
(2, '4', 1, '2+1', 90.00, 'dolu'),
-- C Blok Daireleri
(3, '1', 0, '4+1', 150.00, 'dolu'),
(3, '2', 0, '3+1', 110.00, 'dolu'),
(3, '3', 1, '4+1', 150.00, 'tadilatda'),
(3, '4', 1, '3+1', 110.00, 'dolu');

-- TEST KULLANICILAR (Geliştirme Ortamı İçin)
-- NOT: Bu veriler yalnızca test ve geliştirme amaçlıdır
-- Şifre: 12345678 (Tüm kullanıcılar için)
INSERT INTO users (name, email, password, phone, role, status) VALUES
-- Yönetici Test Hesabı
('Admin Kullanıcı', 'admin@site.com', '$2y$10$2AVbtSX.9TB11njdWMKrfOfErpXABzDgh9TqZoB8h3e.vYKQqcTtG', '0500 000 0001', 'admin', 'aktif'),
-- Personel Test Hesabı
('Personel Kullanıcı', 'personel@site.com', '$2y$10$2AVbtSX.9TB11njdWMKrfOfErpXABzDgh9TqZoB8h3e.vYKQqcTtG', '0500 000 0002', 'personel', 'aktif'),
-- Sakin Test Hesabı
('Sakin Kullanıcı', 'sakin@site.com', '$2y$10$2AVbtSX.9TB11njdWMKrfOfErpXABzDgh9TqZoB8h3e.vYKQqcTtG', '0500 000 0003', 'sakin', 'aktif');

-- Oturumlar (Daire - Sakin ilişkileri)
-- Sakin kullanıcısını A Blok 1 numaralı daireye atıyoruz
INSERT INTO occupancies (apartment_id, user_id, is_owner, start_date, end_date, notes) VALUES
(1, 3, TRUE, '2025-01-01', NULL, 'Test kullanıcısı - Ev sahibi');

-- Kategoriler
INSERT INTO categories (name, description, type, icon, color) VALUES
-- Talep Kategorileri
('Tadilat', 'Daire içi tadilat ve onarım işleri', 'talep', 'fas fa-tools', '#ff6b6b'),
('Tesisat', 'Su, doğalgaz ve kanalizasyon sorunları', 'talep', 'fas fa-wrench', '#4ecdc4'),
('Elektrik', 'Elektrik arızaları ve sorunları', 'talep', 'fas fa-bolt', '#ffe66d'),
('Güvenlik', 'Güvenlik ile ilgili talepler', 'talep', 'fas fa-shield-alt', '#a8dadc'),
('Temizlik', 'Ortak alan temizliği talepleri', 'talep', 'fas fa-broom', '#95e1d3'),
('Asansör', 'Asansör arızaları ve bakım', 'talep', 'fas fa-elevator', '#f38181'),
('Otopark', 'Otopark ile ilgili sorunlar', 'talep', 'fas fa-parking', '#aa96da'),
('Diğer', 'Diğer talepler', 'talep', 'fas fa-ellipsis-h', '#9b9b9b'),
-- Duyuru Kategorileri
('Genel Duyuru', 'Genel bilgilendirmeler', 'duyuru', 'fas fa-bullhorn', '#5f27cd'),
('Bakım Onarım', 'Bakım ve onarım duyuruları', 'duyuru', 'fas fa-hammer', '#ee5a6f'),
('Toplantı', 'Toplantı duyuruları', 'duyuru', 'fas fa-users', '#00d2d3'),
('Ödeme', 'Aidat ve ödeme bildirimleri', 'duyuru', 'fas fa-money-bill-wave', '#54a0ff'),
('Etkinlik', 'Sosyal etkinlik duyuruları', 'duyuru', 'fas fa-calendar-star', '#ff9ff3');

-- Talepler (Test verisi olarak sadece bir örnek talep)
INSERT INTO tickets (user_id, apartment_id, category_id, title, description, priority, status, assigned_to) VALUES
(3, 1, 2, 'Test Talep - Musluk Tamiri', 'Bu bir test talebidir. Geliştirme sürecinde kullanılmak üzere oluşturulmuştur.', 'normal', 'beklemede', 2);

-- Duyurular (Test verisi olarak bir örnek duyuru)
INSERT INTO announcements (user_id, category_id, title, content, priority, status, publish_date, expire_date) VALUES
(1, 9, 'Test Duyuru - Sistem Aktif', 'Bu bir test duyurusudur. Sistem başarıyla çalışmaktadır. Geliştirme sürecinde kullanılmak üzere oluşturulmuştur.', 'normal', 'yayında', NOW(), NULL);

-- Bildirimler (Test verisi olarak bir örnek bildirim)
INSERT INTO notifications (user_id, type, title, message, link, is_read) VALUES
(3, 'duyuru', 'Test Bildirimi', 'Hoş geldiniz! Bu bir test bildirimidir.', '/resident/announcements', FALSE),
(2, 'talep', 'Test Görevi', 'Size test görevi atandı.', '/staff/tickets/1', FALSE);

-- Tamamlanma tarihlerini güncelle
UPDATE tickets SET completed_at = DATE_SUB(NOW(), INTERVAL 2 DAY) WHERE status = 'tamamlandı';
UPDATE notifications SET read_at = DATE_SUB(NOW(), INTERVAL 1 DAY) WHERE is_read = TRUE;
