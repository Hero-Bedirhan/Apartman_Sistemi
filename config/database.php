<?php
/**
 * Site İstek Şikayet Yönetim Sistemi
 * Veritabanı Konfigürasyonu
 */

return [
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'database' => $_ENV['DB_DATABASE'] ?? 'apartman_db',
    'username' => $_ENV['DB_USERNAME'] ?? 'apartman_user',
    'password' => $_ENV['DB_PASSWORD'] ?? 'Apartman@2024Sec',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
];
