<?php
/**
 * Web Routes
 * Bu dosya tüm web route'larını tanımlar
 * Not: Şu an route'lar public/index.php içinde tanımlıdır
 */

// Route tanımları public/index.php dosyasındadır.
// İleride route'lar buraya taşınabilir.

return [
    // Auth
    'GET /login' => [AuthController::class, 'loginForm'],
    'POST /login' => [AuthController::class, 'login'],
    'GET /logout' => [AuthController::class, 'logout'],
    'GET /profile' => [AuthController::class, 'profile'],
    'POST /profile' => [AuthController::class, 'updateProfile'],
    
    // Admin
    'GET /admin/dashboard' => [AdminController::class, 'dashboard'],
    'GET /admin/users' => [AdminController::class, 'users'],
    'GET /admin/blocks' => [AdminController::class, 'blocks'],
    'GET /admin/apartments' => [AdminController::class, 'apartments'],
    'GET /admin/categories' => [AdminController::class, 'categories'],
    'GET /admin/tickets' => [AdminController::class, 'tickets'],
    'GET /admin/announcements' => [AdminController::class, 'announcements'],
    'GET /admin/reports' => [AdminController::class, 'reports'],
    
    // Staff
    'GET /staff/dashboard' => [StaffController::class, 'dashboard'],
    'GET /staff/tickets' => [StaffController::class, 'myTickets'],
    'GET /staff/notifications' => [StaffController::class, 'notifications'],
    'GET /staff/stats' => [StaffController::class, 'stats'],
    
    // Resident
    'GET /resident/dashboard' => [ResidentController::class, 'dashboard'],
    'GET /resident/tickets' => [ResidentController::class, 'myTickets'],
    'GET /resident/tickets/create' => [ResidentController::class, 'createTicket'],
    'GET /resident/public-tickets' => [ResidentController::class, 'publicTickets'],
    'GET /resident/announcements' => [ResidentController::class, 'announcements'],
    'GET /resident/notifications' => [ResidentController::class, 'notifications'],
];
