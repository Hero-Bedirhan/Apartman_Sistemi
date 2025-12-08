<?php
/**
 * Site İstek Şikayet Yönetim Sistemi
 * Uygulama Konfigürasyonu
 */

return [
    'name' => 'Site Yönetim Sistemi',
    'version' => '1.0.0',
    'timezone' => 'Europe/Istanbul',
    'locale' => 'tr',
    'debug' => $_ENV['APP_DEBUG'] ?? true,
    'url' => $_ENV['APP_URL'] ?? 'http://localhost',
    
    // Roller
    'roles' => [
        'admin' => 'Yönetici',
        'staff' => 'Personel',
        'resident' => 'Site Sakini'
    ],
    
    // Talep Durumları
    'ticket_statuses' => [
        'new' => 'Yeni',
        'assigned' => 'Atandı',
        'in_progress' => 'İşlemde',
        'pending' => 'Beklemede',
        'resolved' => 'Çözüldü',
        'closed' => 'Kapandı'
    ],
    
    // Öncelik Seviyeleri
    'priorities' => [
        'low' => 'Düşük',
        'medium' => 'Orta',
        'high' => 'Yüksek',
        'urgent' => 'Acil'
    ],
    
    // Oturum Tipleri
    'occupancy_types' => [
        'owner' => 'Ev Sahibi',
        'tenant' => 'Kiracı'
    ],
    
    // Aksiyon Tipleri
    'action_types' => [
        'created' => 'Oluşturuldu',
        'assigned' => 'Atandı',
        'status_changed' => 'Durum Değişti',
        'comment' => 'Yorum Eklendi',
        'resolved' => 'Çözüldü',
        'closed' => 'Kapandı',
        'rated' => 'Puanlandı'
    ]
];
