-- Site İstek Şikayet Yönetim Sistemi
-- Örnek Veriler (Seeder)

USE apartman_sistemi;

-- ============================================
-- BLOKLAR
-- ============================================
INSERT INTO blocks (block_name, total_floors, description) VALUES
('A Blok', 10, 'Ana giriş yanındaki blok'),
('B Blok', 8, 'Havuz tarafındaki blok'),
('C Blok', 12, 'Otopark üstündeki blok'),
('D Blok', 6, 'Çocuk parkı yanındaki blok');

-- ============================================
-- DAİRELER (Her blok için örnek daireler)
-- ============================================
-- A Blok Daireleri
INSERT INTO apartments (block_id, floor_number, door_number, type, square_meters) VALUES
(1, 1, '1', '2+1', 95.50),
(1, 1, '2', '3+1', 125.00),
(1, 2, '3', '2+1', 95.50),
(1, 2, '4', '3+1', 125.00),
(1, 3, '5', '2+1', 95.50),
(1, 3, '6', '3+1', 125.00),
(1, 4, '7', '2+1', 95.50),
(1, 4, '8', '3+1', 125.00),
(1, 5, '9', '4+1', 150.00),
(1, 5, '10', '4+1', 150.00);

-- B Blok Daireleri
INSERT INTO apartments (block_id, floor_number, door_number, type, square_meters) VALUES
(2, 1, '1', '1+1', 65.00),
(2, 1, '2', '2+1', 90.00),
(2, 2, '3', '1+1', 65.00),
(2, 2, '4', '2+1', 90.00),
(2, 3, '5', '2+1', 90.00),
(2, 3, '6', '3+1', 120.00);

-- C Blok Daireleri
INSERT INTO apartments (block_id, floor_number, door_number, type, square_meters) VALUES
(3, 1, '1', '3+1', 130.00),
(3, 1, '2', '3+1', 130.00),
(3, 2, '3', '2+1', 100.00),
(3, 2, '4', '2+1', 100.00);

-- D Blok Daireleri
INSERT INTO apartments (block_id, floor_number, door_number, type, square_meters) VALUES
(4, 1, '1', '1+1', 55.00),
(4, 1, '2', '1+1', 55.00),
(4, 2, '3', '2+1', 85.00),
(4, 2, '4', '2+1', 85.00);

-- ============================================
-- KULLANICILAR
-- ============================================
-- Şifreler: 123456 (password_hash ile hashlenmiş)
INSERT INTO users (full_name, email, password, phone, role, is_active) VALUES
-- Yöneticiler
('Ahmet Yılmaz', 'admin@siteyonetim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05321234567', 'admin', 1),
('Fatma Demir', 'fatma.demir@siteyonetim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05329876543', 'admin', 1),

-- Personeller
('Mehmet Kaya', 'mehmet.kaya@siteyonetim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05331112233', 'staff', 1),
('Ali Öztürk', 'ali.ozturk@siteyonetim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05334445566', 'staff', 1),
('Hasan Yıldız', 'hasan.yildiz@siteyonetim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05337778899', 'staff', 1),
('Veli Çelik', 'veli.celik@siteyonetim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05339990011', 'staff', 1),

-- Site Sakinleri
('Ayşe Şahin', 'ayse.sahin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05351234567', 'resident', 1),
('Mustafa Arslan', 'mustafa.arslan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05352345678', 'resident', 1),
('Zeynep Koç', 'zeynep.koc@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05353456789', 'resident', 1),
('Emre Aydın', 'emre.aydin@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05354567890', 'resident', 1),
('Selin Eren', 'selin.eren@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05355678901', 'resident', 1),
('Burak Güneş', 'burak.gunes@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '05356789012', 'resident', 1);

-- ============================================
-- OTURUM BİLGİLERİ (Kullanıcı-Daire İlişkisi)
-- ============================================
INSERT INTO occupancy (user_id, apartment_id, type, start_date, is_current) VALUES
(7, 1, 'owner', '2020-01-15', 1),    -- Ayşe Şahin - A Blok Daire 1
(8, 2, 'tenant', '2022-06-01', 1),   -- Mustafa Arslan - A Blok Daire 2
(9, 5, 'owner', '2019-03-20', 1),    -- Zeynep Koç - A Blok Daire 5
(10, 11, 'tenant', '2023-01-01', 1), -- Emre Aydın - B Blok Daire 1
(11, 17, 'owner', '2021-07-15', 1),  -- Selin Eren - C Blok Daire 1
(12, 21, 'tenant', '2023-09-01', 1); -- Burak Güneş - D Blok Daire 1

-- ============================================
-- KATEGORİLER
-- ============================================
INSERT INTO categories (name, description, icon, color, sla_hours, default_priority, auto_assign_to, sort_order) VALUES
('Elektrik Arızası', 'Elektrik kesintisi, priz arızası, aydınlatma sorunları', 'fas fa-bolt', '#f39c12', 24, 'high', 3, 1),
('Su Tesisatı', 'Su kaçağı, tıkanıklık, sıcak su problemi', 'fas fa-tint', '#3498db', 12, 'high', 4, 2),
('Asansör Arızası', 'Asansör arızası ve bakım talepleri', 'fas fa-elevator', '#e74c3c', 4, 'urgent', 5, 3),
('Temizlik', 'Ortak alan temizlik talepleri', 'fas fa-broom', '#27ae60', 48, 'low', 6, 4),
('Güvenlik', 'Güvenlik ile ilgili şikayet ve öneriler', 'fas fa-shield-alt', '#9b59b6', 24, 'high', NULL, 5),
('Otopark', 'Otopark düzeni ve sorunları', 'fas fa-parking', '#1abc9c', 72, 'medium', NULL, 6),
('Bahçe/Peyzaj', 'Bahçe bakımı ve peyzaj talepleri', 'fas fa-leaf', '#2ecc71', 96, 'low', NULL, 7),
('Isıtma/Soğutma', 'Merkezi ısıtma ve klima sorunları', 'fas fa-thermometer-half', '#e67e22', 24, 'medium', 3, 8),
('Gürültü Şikayeti', 'Komşu gürültüsü şikayetleri', 'fas fa-volume-up', '#95a5a6', 48, 'medium', NULL, 9),
('Diğer', 'Diğer talep ve öneriler', 'fas fa-ellipsis-h', '#7f8c8d', 72, 'low', NULL, 10);

-- ============================================
-- ÖRNEK TALEPLERİ
-- ============================================
INSERT INTO tickets (user_id, apartment_id, category_id, assigned_to, title, description, priority, status, is_public, location_detail, satisfaction_score, resolved_at, closed_at, created_at) VALUES
-- Çözülmüş talepler
(7, 1, 1, 3, 'Salon lambası yanmıyor', 'Salondaki tavan lambası 2 gündür yanmıyor, ampul değiştirildi ama yine çalışmıyor.', 'medium', 'closed', 0, 'Salon', 5, '2024-11-20 14:30:00', '2024-11-20 15:00:00', '2024-11-18 09:00:00'),
(8, 2, 2, 4, 'Mutfak lavabosunda tıkanıklık', 'Mutfak lavabosundan su akışı çok yavaş, muhtemelen tıkanıklık var.', 'high', 'closed', 0, 'Mutfak', 4, '2024-11-19 11:00:00', '2024-11-19 12:30:00', '2024-11-19 08:00:00'),
(9, 5, 3, 5, 'A Blok asansör sesi geliyor', 'A blok asansöründen garip sesler geliyor, bakıma ihtiyaç var gibi.', 'urgent', 'closed', 1, 'A Blok Asansör', 5, '2024-11-15 16:00:00', '2024-11-15 17:00:00', '2024-11-15 10:00:00'),

-- İşlemde olan talepler
(10, 11, 4, 6, 'Merdiven temizliği yetersiz', 'B Blok merdivenleri düzenli temizlenmiyor, lütfen ilgilenilsin.', 'low', 'in_progress', 1, 'B Blok Merdivenler', NULL, NULL, NULL, '2024-11-28 14:00:00'),
(11, 17, 8, 3, 'Kalorifer yeterli ısıtmıyor', 'Dairemizde kalorifer petekleri yeterli ısı vermiyor.', 'medium', 'in_progress', 0, 'Tüm daire', NULL, NULL, NULL, '2024-11-27 09:30:00'),

-- Atanmış talepler
(12, 21, 1, 3, 'Koridor aydınlatması', 'D Blok 2. kat koridorunda lambalar yanmıyor.', 'medium', 'assigned', 1, 'D Blok 2. Kat Koridor', NULL, NULL, NULL, '2024-11-29 10:00:00'),

-- Beklemede olan talepler
(7, 1, 2, 4, 'Banyo musluğu damlıyor', 'Banyo musluğundan sürekli su damlıyor, conta değişimi gerekebilir.', 'low', 'pending', 0, 'Banyo', NULL, NULL, NULL, '2024-11-25 16:00:00'),

-- Yeni talepler
(8, 2, 5, NULL, 'Gece güvenlik eksikliği', 'Gece saatlerinde güvenlik personeli görünmüyor.', 'high', 'new', 1, 'Site Genel', NULL, NULL, NULL, '2024-11-30 08:00:00'),
(9, 5, 6, NULL, 'Misafir otoparkı yetersiz', 'Hafta sonları misafir otoparkında yer bulmak çok zor.', 'medium', 'new', 1, 'Misafir Otoparkı', NULL, NULL, NULL, '2024-11-30 11:00:00'),
(10, 11, 9, NULL, 'Üst kat gürültüsü', 'Üst kattaki komşulardan gece geç saatlerde gürültü geliyor.', 'medium', 'new', 0, 'B Blok Daire 3', NULL, NULL, NULL, '2024-12-01 22:00:00');

-- ============================================
-- TALEP AKSİYONLARI (Tarihçe)
-- ============================================
INSERT INTO ticket_actions (ticket_id, user_id, action_type, old_value, new_value, description, is_internal, created_at) VALUES
-- Ticket 1 tarihçesi
(1, 7, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-18 09:00:00'),
(1, 1, 'assigned', NULL, '3', 'Talep Mehmet Kaya\'ya atandı', 0, '2024-11-18 09:30:00'),
(1, 3, 'status_changed', 'assigned', 'in_progress', 'İşleme alındı', 0, '2024-11-18 10:00:00'),
(1, 3, 'comment', NULL, NULL, 'Sigorta kontrol edildi, sorun sigortada değil. Kablo bağlantısı kontrol edilecek.', 0, '2024-11-19 14:00:00'),
(1, 3, 'resolved', 'in_progress', 'resolved', 'Kablo bağlantısı yenilendi, lamba çalışıyor.', 0, '2024-11-20 14:30:00'),
(1, 7, 'rated', NULL, '5', 'Çok hızlı ve kaliteli çözüm, teşekkürler!', 0, '2024-11-20 15:00:00'),
(1, 7, 'closed', 'resolved', 'closed', 'Talep kapatıldı', 0, '2024-11-20 15:00:00'),

-- Ticket 2 tarihçesi
(2, 8, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-19 08:00:00'),
(2, 1, 'assigned', NULL, '4', 'Talep Ali Öztürk\'e atandı', 0, '2024-11-19 08:15:00'),
(2, 4, 'status_changed', 'assigned', 'in_progress', 'İşleme alındı', 0, '2024-11-19 09:00:00'),
(2, 4, 'resolved', 'in_progress', 'resolved', 'Tıkanıklık açıldı, sifon temizlendi.', 0, '2024-11-19 11:00:00'),
(2, 8, 'rated', NULL, '4', 'Sorun çözüldü, teşekkürler.', 0, '2024-11-19 12:30:00'),
(2, 8, 'closed', 'resolved', 'closed', 'Talep kapatıldı', 0, '2024-11-19 12:30:00'),

-- Ticket 3 tarihçesi
(3, 9, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-15 10:00:00'),
(3, 1, 'assigned', NULL, '5', 'Acil - Talep Hasan Yıldız\'a atandı', 0, '2024-11-15 10:05:00'),
(3, 5, 'status_changed', 'assigned', 'in_progress', 'Asansör bakıma alındı', 0, '2024-11-15 10:30:00'),
(3, 5, 'comment', NULL, NULL, 'Asansör motoru kontrol edildi, kayış gevşekliği tespit edildi.', 1, '2024-11-15 12:00:00'),
(3, 5, 'resolved', 'in_progress', 'resolved', 'Kayış sıkıştırıldı ve yağlama yapıldı. Asansör normal çalışıyor.', 0, '2024-11-15 16:00:00'),
(3, 9, 'rated', NULL, '5', 'Çok hızlı müdahale, teşekkürler!', 0, '2024-11-15 17:00:00'),
(3, 9, 'closed', 'resolved', 'closed', 'Talep kapatıldı', 0, '2024-11-15 17:00:00'),

-- Ticket 4 tarihçesi
(4, 10, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-28 14:00:00'),
(4, 1, 'assigned', NULL, '6', 'Talep Veli Çelik\'e atandı', 0, '2024-11-28 14:30:00'),
(4, 6, 'status_changed', 'assigned', 'in_progress', 'Temizlik planlandı', 0, '2024-11-29 08:00:00'),

-- Ticket 5 tarihçesi
(5, 11, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-27 09:30:00'),
(5, 1, 'assigned', NULL, '3', 'Talep Mehmet Kaya\'ya atandı', 0, '2024-11-27 10:00:00'),
(5, 3, 'status_changed', 'assigned', 'in_progress', 'İnceleme yapılacak', 0, '2024-11-27 11:00:00'),

-- Ticket 6 tarihçesi
(6, 12, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-29 10:00:00'),
(6, 1, 'assigned', NULL, '3', 'Talep Mehmet Kaya\'ya atandı', 0, '2024-11-29 10:30:00'),

-- Ticket 7 tarihçesi
(7, 7, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-25 16:00:00'),
(7, 1, 'assigned', NULL, '4', 'Talep Ali Öztürk\'e atandı', 0, '2024-11-25 16:30:00'),
(7, 4, 'status_changed', 'assigned', 'pending', 'Parça siparişi verildi, 3-5 gün içinde gelecek.', 0, '2024-11-26 10:00:00'),

-- Yeni talepler (sadece oluşturuldu)
(8, 8, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-30 08:00:00'),
(9, 9, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-11-30 11:00:00'),
(10, 10, 'created', NULL, 'new', 'Talep oluşturuldu', 0, '2024-12-01 22:00:00');

-- ============================================
-- DUYURULAR
-- ============================================
INSERT INTO announcements (user_id, title, content, type, target_blocks, is_active, publish_at, expire_at) VALUES
(1, 'Aralık Ayı Aidat Hatırlatması', 'Değerli site sakinlerimiz, Aralık ayı aidatlarının son ödeme tarihi 15 Aralık 2024\'tür. Lütfen ödemelerinizi zamanında yapınız.', 'info', NULL, 1, '2024-12-01 00:00:00', '2024-12-15 23:59:59'),
(1, 'A Blok Asansör Bakımı', 'A Blok asansörü 5 Aralık 2024 Perşembe günü saat 09:00-17:00 arası planlı bakım nedeniyle hizmet dışı olacaktır.', 'maintenance', '["1"]', 1, '2024-12-03 00:00:00', '2024-12-05 23:59:59'),
(2, 'Kış Mevsimi Uyarısı', 'Kış mevsimi boyunca balkonlarda buz sarkıtı oluşumuna dikkat ediniz. Balkon ve pencereleri kontrol etmenizi rica ederiz.', 'warning', NULL, 1, '2024-12-01 00:00:00', '2025-03-01 00:00:00'),
(1, 'Yılbaşı Kutlaması', 'Değerli komşularımız, 31 Aralık akşamı site ortak alanında yılbaşı kutlaması düzenlenecektir. Tüm site sakinleri davetlidir.', 'info', NULL, 1, '2024-12-20 00:00:00', '2025-01-01 00:00:00');

-- ============================================
-- BİLDİRİMLER
-- ============================================
INSERT INTO notifications (user_id, type, title, message, data, is_read, created_at) VALUES
(7, 'ticket_update', 'Talebiniz Çözüldü', 'Salon lambası sorununuz çözüldü. Lütfen onaylayınız.', '{"ticket_id": 1}', 1, '2024-11-20 14:30:00'),
(8, 'ticket_update', 'Talebiniz Çözüldü', 'Mutfak tıkanıklığı sorununuz çözüldü. Lütfen onaylayınız.', '{"ticket_id": 2}', 1, '2024-11-19 11:00:00'),
(3, 'ticket_assigned', 'Yeni Görev Atandı', 'Size yeni bir görev atandı: Koridor aydınlatması', '{"ticket_id": 6}', 0, '2024-11-29 10:30:00'),
(4, 'ticket_assigned', 'Yeni Görev Atandı', 'Size yeni bir görev atandı: Banyo musluğu damlıyor', '{"ticket_id": 7}', 1, '2024-11-25 16:30:00'),
(7, 'announcement', 'Yeni Duyuru', 'Aralık Ayı Aidat Hatırlatması', '{"announcement_id": 1}', 0, '2024-12-01 00:00:00'),
(8, 'announcement', 'Yeni Duyuru', 'Aralık Ayı Aidat Hatırlatması', '{"announcement_id": 1}', 0, '2024-12-01 00:00:00');
