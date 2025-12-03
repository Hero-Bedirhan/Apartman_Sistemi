<?php
/**
 * Site İstek Şikayet Yönetim Sistemi
 * Ana Giriş Noktası
 */

// Hata raporlama
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Zaman dilimi
date_default_timezone_set('Europe/Istanbul');

// Autoload
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/Session.php';
require_once __DIR__ . '/../app/Auth.php';

// Controllers
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/AdminController.php';
require_once __DIR__ . '/../app/Controllers/StaffController.php';
require_once __DIR__ . '/../app/Controllers/ResidentController.php';

// Oturumu başlat
Session::start();

// Router
$router = new Router();

// ==================== GENEL ROTALAR ====================
$router->get('/', function() {
    redirectToUserDashboard();
});

// Eğer hiç rota eşleşmezse de root'a yönlendir
function redirectToUserDashboard() {
    if (Auth::check()) {
        switch (Auth::role()) {
            case 'admin':
                header('Location: /admin/dashboard');
                break;
            case 'staff':
                header('Location: /staff/dashboard');
                break;
            case 'resident':
                header('Location: /resident/dashboard');
                break;
            default:
                header('Location: /login');
        }
    } else {
        header('Location: /login');
    }
    exit;
}

// ==================== AUTH ROTALARI ====================
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->get('/profile', [AuthController::class, 'profile']);
$router->post('/profile', [AuthController::class, 'updateProfile']);

// ==================== ADMIN ROTALARI ====================
$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);

// Kullanıcı Yönetimi
$router->get('/admin/users', [AdminController::class, 'users']);
$router->get('/admin/users/create', [AdminController::class, 'createUser']);
$router->post('/admin/users', [AdminController::class, 'storeUser']);
$router->get('/admin/users/{id}/edit', [AdminController::class, 'editUser']);
$router->post('/admin/users/{id}', [AdminController::class, 'updateUser']);
$router->post('/admin/users/{id}/delete', [AdminController::class, 'deleteUser']);

// Blok Yönetimi
$router->get('/admin/blocks', [AdminController::class, 'blocks']);
$router->post('/admin/blocks', [AdminController::class, 'storeBlock']);
$router->post('/admin/blocks/{id}', [AdminController::class, 'updateBlock']);

// Daire Yönetimi
$router->get('/admin/apartments', [AdminController::class, 'apartments']);
$router->post('/admin/apartments', [AdminController::class, 'storeApartment']);
$router->post('/admin/apartments/{id}', [AdminController::class, 'updateApartment']);

// Kategori Yönetimi
$router->get('/admin/categories', [AdminController::class, 'categories']);
$router->post('/admin/categories', [AdminController::class, 'storeCategory']);
$router->post('/admin/categories/{id}', [AdminController::class, 'updateCategory']);

// Talep Yönetimi
$router->get('/admin/tickets', [AdminController::class, 'tickets']);
$router->get('/admin/tickets/{id}', [AdminController::class, 'ticketDetail']);
$router->post('/admin/tickets/{id}/assign', [AdminController::class, 'assignTicket']);
$router->post('/admin/tickets/{id}/status', [AdminController::class, 'updateTicketStatus']);
$router->post('/admin/tickets/{id}/comment', [AdminController::class, 'addTicketComment']);

// Duyuru Yönetimi
$router->get('/admin/announcements', [AdminController::class, 'announcements']);
$router->post('/admin/announcements', [AdminController::class, 'storeAnnouncement']);
$router->post('/admin/announcements/{id}', [AdminController::class, 'updateAnnouncement']);
$router->post('/admin/announcements/{id}/delete', [AdminController::class, 'deleteAnnouncement']);

// Raporlar
$router->get('/admin/reports', [AdminController::class, 'reports']);

// API
$router->get('/admin/api/apartments', [AdminController::class, 'getApartmentsByBlock']);
$router->get('/admin/reports/export', [AdminController::class, 'exportReport']);

// ==================== PERSONEL ROTALARI ====================
$router->get('/staff/dashboard', [StaffController::class, 'dashboard']);
$router->get('/staff/tickets', [StaffController::class, 'myTickets']);
$router->get('/staff/tickets/{id}', [StaffController::class, 'ticketDetail']);
$router->post('/staff/tickets/{id}/status', [StaffController::class, 'updateStatus']);
$router->post('/staff/tickets/{id}/comment', [StaffController::class, 'addComment']);
$router->post('/staff/tickets/{id}/resolve', [StaffController::class, 'resolveTicket']);
$router->get('/staff/notifications', [StaffController::class, 'notifications']);
$router->post('/staff/notifications/read', [StaffController::class, 'markNotificationsRead']);
$router->get('/staff/stats', [StaffController::class, 'stats']);

// ==================== SAKİN ROTALARI ====================
$router->get('/resident/dashboard', [ResidentController::class, 'dashboard']);
$router->get('/resident/tickets', [ResidentController::class, 'myTickets']);
$router->get('/resident/tickets/create', [ResidentController::class, 'createTicket']);
$router->post('/resident/tickets', [ResidentController::class, 'storeTicket']);
$router->get('/resident/tickets/{id}', [ResidentController::class, 'ticketDetail']);
$router->post('/resident/tickets/{id}/rate', [ResidentController::class, 'rateTicket']);
$router->post('/resident/tickets/{id}/comment', [ResidentController::class, 'addComment']);
$router->get('/resident/public-tickets', [ResidentController::class, 'publicTickets']);
$router->get('/resident/announcements', [ResidentController::class, 'announcements']);
$router->get('/resident/notifications', [ResidentController::class, 'notifications']);
$router->post('/resident/notifications/read', [ResidentController::class, 'markNotificationsRead']);

// ==================== API ROTALARI ====================
$router->get('/api/notifications', [AuthController::class, 'getNotifications']);
$router->post('/api/notifications/{id}/read', [AuthController::class, 'markNotificationRead']);
$router->get('/api/search', [AuthController::class, 'search']);

// Dispatch
$router->dispatch();
