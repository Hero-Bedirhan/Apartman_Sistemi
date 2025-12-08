<?php
/**
 * User Model Test Script
 * Kullanıcı modelinin ve giriş fonksiyonlarının testini yapar
 */

require_once __DIR__ . '/app/Database.php';
require_once __DIR__ . '/app/Models/User.php';
require_once __DIR__ . '/app/Auth.php';

echo "=== User Model ve Login Testi ===\n\n";

// Test 1: Kullanıcıları listele
echo "1. Veritabanındaki kullanıcılar:\n";
$users = User::all();
foreach ($users as $user) {
    echo "   - ID: {$user->id}, Email: {$user->email}, Role: {$user->role}, Status: {$user->status}\n";
    echo "     Name (db): {$user->name}\n";
    echo "     Full Name (magic): {$user->full_name}\n";
}

echo "\n2. Email ile kullanıcı bulma testi:\n";
$testEmail = 'admin@site.com';
$user = User::findByEmail($testEmail);
if ($user) {
    echo "   ✓ Kullanıcı bulundu: {$user->full_name}\n";
    echo "   - Email: {$user->email}\n";
    echo "   - Role: {$user->role}\n";
    echo "   - Status: {$user->status}\n";
    echo "   - Is Active: " . ($user->is_active ? 'true' : 'false') . "\n";
} else {
    echo "   ✗ Kullanıcı bulunamadı!\n";
}

echo "\n3. Şifre doğrulama testi:\n";
$testPassword = '12345678';
if ($user) {
    if ($user->verifyPassword($testPassword)) {
        echo "   ✓ Şifre doğru!\n";
    } else {
        echo "   ✗ Şifre yanlış!\n";
    }
}

echo "\n4. Auth::attempt testi:\n";
echo "   Test bilgileri: {$testEmail} / {$testPassword}\n";
// Session'ı başlat (Auth::attempt için gerekli)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (Auth::attempt($testEmail, $testPassword)) {
    echo "   ✓ Giriş başarılı!\n";
    echo "   - User ID: " . Auth::id() . "\n";
    echo "   - User Role: " . Auth::role() . "\n";
} else {
    echo "   ✗ Giriş başarısız!\n";
}

echo "\n=== Test Tamamlandı ===\n";
