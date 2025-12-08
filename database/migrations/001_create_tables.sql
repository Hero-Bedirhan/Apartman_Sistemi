-- Apartman Yönetim Sistemi - Veritabanı Oluşturma
-- Karakter seti: UTF-8 (utf8mb4)
-- Tüm tablolar UTF-8 Türkçe karakter desteği ile oluşturulacak

-- Bloklar tablosu
CREATE TABLE IF NOT EXISTS blocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT 'Blok adı (A, B, C vb.)',
    description TEXT COMMENT 'Blok açıklaması',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Apartman blokları';

-- Daireler tablosu
CREATE TABLE IF NOT EXISTS apartments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    block_id INT NOT NULL COMMENT 'Bağlı olduğu blok',
    apartment_number VARCHAR(20) NOT NULL COMMENT 'Daire numarası',
    floor INT NOT NULL COMMENT 'Kat numarası',
    type VARCHAR(50) COMMENT 'Daire tipi (2+1, 3+1 vb.)',
    area DECIMAL(10,2) COMMENT 'Daire alanı (m²)',
    status ENUM('boş', 'dolu', 'tadilatda') DEFAULT 'boş' COMMENT 'Daire durumu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (block_id) REFERENCES blocks(id) ON DELETE CASCADE,
    UNIQUE KEY unique_apartment (block_id, apartment_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Daireler';

-- Kullanıcılar tablosu
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT 'Ad Soyad',
    email VARCHAR(100) NOT NULL UNIQUE COMMENT 'E-posta adresi',
    password VARCHAR(255) NOT NULL COMMENT 'Şifre (hash)',
    phone VARCHAR(20) COMMENT 'Telefon numarası',
    role ENUM('admin', 'personel', 'sakin') NOT NULL DEFAULT 'sakin' COMMENT 'Kullanıcı rolü',
    status ENUM('aktif', 'pasif') DEFAULT 'aktif' COMMENT 'Hesap durumu',
    last_login_at TIMESTAMP NULL COMMENT 'Son giriş zamanı',
    profile_photo VARCHAR(255) COMMENT 'Profil fotoğrafı yolu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Kullanıcılar (Admin, Personel, Sakinler)';

-- Oturumlar tablosu (Daire - Sakin ilişkisi)
CREATE TABLE IF NOT EXISTS occupancies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apartment_id INT NOT NULL COMMENT 'Daire ID',
    user_id INT NOT NULL COMMENT 'Sakin ID',
    is_owner BOOLEAN DEFAULT FALSE COMMENT 'Ev sahibi mi?',
    start_date DATE NOT NULL COMMENT 'Başlangıç tarihi',
    end_date DATE COMMENT 'Bitiş tarihi (NULL ise aktif)',
    notes TEXT COMMENT 'Notlar',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Daire oturum kayıtları';

-- Kategoriler tablosu
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE COMMENT 'Kategori adı',
    description TEXT COMMENT 'Kategori açıklaması',
    type ENUM('talep', 'duyuru') NOT NULL DEFAULT 'talep' COMMENT 'Kategori tipi',
    icon VARCHAR(50) COMMENT 'İkon sınıfı',
    color VARCHAR(20) COMMENT 'Renk kodu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Talep ve duyuru kategorileri';

-- Talepler tablosu
CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'Talebi oluşturan kullanıcı',
    apartment_id INT COMMENT 'İlgili daire',
    category_id INT NOT NULL COMMENT 'Talep kategorisi',
    title VARCHAR(200) NOT NULL COMMENT 'Talep başlığı',
    description TEXT NOT NULL COMMENT 'Talep detayı',
    priority ENUM('düşük', 'normal', 'yüksek', 'acil') DEFAULT 'normal' COMMENT 'Öncelik seviyesi',
    status ENUM('beklemede', 'inceleniyor', 'devam ediyor', 'tamamlandı', 'iptal') DEFAULT 'beklemede' COMMENT 'Talep durumu',
    assigned_to INT COMMENT 'Atanan personel',
    attachment VARCHAR(255) COMMENT 'Ek dosya yolu',
    response TEXT COMMENT 'Personel yanıtı',
    completed_at TIMESTAMP NULL COMMENT 'Tamamlanma zamanı',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Sakin talepleri';

-- Duyurular tablosu
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'Duyuruyu oluşturan kullanıcı',
    category_id INT NOT NULL COMMENT 'Duyuru kategorisi',
    title VARCHAR(200) NOT NULL COMMENT 'Duyuru başlığı',
    content TEXT NOT NULL COMMENT 'Duyuru içeriği',
    priority ENUM('düşük', 'normal', 'yüksek') DEFAULT 'normal' COMMENT 'Öncelik seviyesi',
    status ENUM('taslak', 'yayında', 'arşiv') DEFAULT 'yayında' COMMENT 'Duyuru durumu',
    publish_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Yayın tarihi',
    expire_date TIMESTAMP NULL COMMENT 'Son geçerlilik tarihi',
    attachment VARCHAR(255) COMMENT 'Ek dosya yolu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Duyurular';

-- Bildirimler tablosu
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'Bildirimi alacak kullanıcı',
    type VARCHAR(50) NOT NULL COMMENT 'Bildirim tipi',
    title VARCHAR(200) NOT NULL COMMENT 'Bildirim başlığı',
    message TEXT NOT NULL COMMENT 'Bildirim mesajı',
    link VARCHAR(255) COMMENT 'İlgili sayfa linki',
    is_read BOOLEAN DEFAULT FALSE COMMENT 'Okundu mu?',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_at TIMESTAMP NULL COMMENT 'Okunma zamanı',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_unread (user_id, is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Kullanıcı bildirimleri';

-- İndeksler
CREATE INDEX idx_apartments_status ON apartments(status);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_tickets_status ON tickets(status);
CREATE INDEX idx_tickets_user ON tickets(user_id);
CREATE INDEX idx_tickets_assigned ON tickets(assigned_to);
CREATE INDEX idx_announcements_status ON announcements(status);
CREATE INDEX idx_announcements_publish ON announcements(publish_date);
