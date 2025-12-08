<?php
/**
 * Türkçe Karakter Test Sayfası
 */

// UTF-8 Encoding
header('Content-Type: text/html; charset=utf-8');
ini_set('default_charset', 'UTF-8');
mb_internal_encoding('UTF-8');

// Veritabanı bağlantısı
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance();

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Türkçe Karakter Testi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .test-box { 
            border: 2px solid #28a745; 
            padding: 20px; 
            margin: 20px 0; 
            border-radius: 10px;
            background: #f8f9fa;
        }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .turkish-chars {
            font-size: 24px;
            font-weight: bold;
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">🇹🇷 Türkçe Karakter Testi</h1>
        
        <!-- Test 1: Statik HTML -->
        <div class="test-box">
            <h3>✅ Test 1: Statik HTML Türkçe Karakterler</h3>
            <div class="turkish-chars">
                Küçük harfler: ş ğ ü ö ç ı<br>
                Büyük harfler: Ş Ğ Ü Ö Ç İ<br>
                Örnek kelimeler: Şehir, Öğrenci, Çalışma, Türkçe, Güzel, İstanbul
            </div>
        </div>

        <!-- Test 2: PHP Değişkenleri -->
        <div class="test-box">
            <h3>✅ Test 2: PHP Değişkenlerinde Türkçe</h3>
            <?php
                $test_metni = "Türkçe karakterler: ş ğ ü ö ç ı İ Ş Ğ Ü Ö Ç";
                $test_kelimeler = ["şiir", "öğretmen", "çalışkan", "ırmak", "güzel"];
            ?>
            <div class="turkish-chars">
                <?= $test_metni ?><br>
                Kelimeler: <?= implode(", ", $test_kelimeler) ?>
            </div>
        </div>

        <!-- Test 3: Veritabanı Charset Bilgisi -->
        <div class="test-box">
            <h3>✅ Test 3: Veritabanı Charset Ayarları</h3>
            <?php
                $charset_info = $db->fetch("SELECT 
                    @@character_set_database as db_charset,
                    @@collation_database as db_collation,
                    @@character_set_client as client_charset,
                    @@character_set_connection as connection_charset,
                    @@character_set_results as results_charset
                ");
            ?>
            <table class="table table-sm">
                <tr><td><strong>Database Charset:</strong></td><td class="success"><?= $charset_info['db_charset'] ?></td></tr>
                <tr><td><strong>Database Collation:</strong></td><td class="success"><?= $charset_info['db_collation'] ?></td></tr>
                <tr><td><strong>Client Charset:</strong></td><td class="success"><?= $charset_info['client_charset'] ?></td></tr>
                <tr><td><strong>Connection Charset:</strong></td><td class="success"><?= $charset_info['connection_charset'] ?></td></tr>
                <tr><td><strong>Results Charset:</strong></td><td class="success"><?= $charset_info['results_charset'] ?></td></tr>
            </table>
        </div>

        <!-- Test 4: Kategoriler -->
        <div class="test-box">
            <h3>✅ Test 4: Veritabanından Kategoriler</h3>
            <?php
                $categories = $db->fetchAll("SELECT id, name FROM categories ORDER BY id LIMIT 5");
            ?>
            <ul class="list-group">
                <?php foreach ($categories as $cat): ?>
                    <li class="list-group-item">
                        <strong>#<?= $cat['id'] ?>:</strong> <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Test 5: Bloklar -->
        <div class="test-box">
            <h3>✅ Test 5: Veritabanından Bloklar</h3>
            <?php
                $blocks = $db->fetchAll("SELECT id, block_name, description FROM blocks ORDER BY id");
            ?>
            <ul class="list-group">
                <?php foreach ($blocks as $block): ?>
                    <li class="list-group-item">
                        <strong><?= htmlspecialchars($block['block_name'], ENT_QUOTES, 'UTF-8') ?>:</strong> 
                        <?= htmlspecialchars($block['description'] ?? 'Açıklama yok', ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Test 6: En Son Duyurular -->
        <div class="test-box">
            <h3>✅ Test 6: Veritabanından Duyurular</h3>
            <?php
                $announcements = $db->fetchAll("SELECT id, title, LEFT(content, 100) as content_preview FROM announcements ORDER BY id DESC LIMIT 3");
            ?>
            <div class="list-group">
                <?php foreach ($announcements as $ann): ?>
                    <div class="list-group-item">
                        <h5><?= htmlspecialchars($ann['title'], ENT_QUOTES, 'UTF-8') ?></h5>
                        <p class="mb-0"><?= htmlspecialchars($ann['content_preview'], ENT_QUOTES, 'UTF-8') ?>...</p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Test 7: Tablo Charset Bilgileri -->
        <div class="test-box">
            <h3>✅ Test 7: Tablo Charset Bilgileri</h3>
            <?php
                $tables = $db->fetchAll("SELECT TABLE_NAME, TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'apartman_sistemi' ORDER BY TABLE_NAME");
            ?>
            <table class="table table-sm table-striped">
                <thead>
                    <tr>
                        <th>Tablo Adı</th>
                        <th>Collation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tables as $table): ?>
                        <tr>
                            <td><?= $table['TABLE_NAME'] ?></td>
                            <td class="<?= strpos($table['TABLE_COLLATION'], 'utf8mb4') !== false ? 'success' : 'error' ?>">
                                <?= $table['TABLE_COLLATION'] ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="alert alert-success mt-4">
            <h4>✅ Türkçe Karakter Testi Tamamlandı!</h4>
            <p class="mb-0">Eğer yukarıdaki tüm testlerde Türkçe karakterler düzgün görünüyorsa, sistem başarıyla yapılandırılmıştır.</p>
            <hr>
            <p class="mb-0"><a href="/admin/dashboard" class="btn btn-primary">Admin Panel'e Dön</a></p>
        </div>
    </div>
</body>
</html>
