<?php
/**
 * Auth Controller
 * Kimlik doğrulama işlemleri
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/User.php';

class AuthController extends Controller {
    
    /**
     * Login sayfası
     */
    public function loginForm(): void {
        if (Auth::check()) {
            $this->redirectToDashboard();
        }
        
        $this->data['csrf_token'] = $this->generateCSRFToken();
        $this->view('auth.login', $this->data);
    }
    
    /**
     * Login işlemi
     */
    public function login(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/login', 'error', 'Geçersiz istek. Lütfen tekrar deneyin.');
        }
        
        $email = trim($this->input('email', ''));
        $password = $this->input('password', '');
        
        if (empty($email) || empty($password)) {
            $this->redirectWith('/login', 'error', 'E-posta ve şifre alanları zorunludur.');
        }
        
        if (Auth::attempt($email, $password)) {
            $this->redirectToDashboard();
        } else {
            $this->redirectWith('/login', 'error', 'E-posta veya şifre hatalı.');
        }
    }
    
    /**
     * Logout işlemi
     */
    public function logout(): void {
        Auth::logout();
        $this->redirectWith('/login', 'success', 'Başarıyla çıkış yaptınız.');
    }
    
    /**
     * Role göre dashboard'a yönlendir
     */
    private function redirectToDashboard(): void {
        switch (Auth::role()) {
            case User::ROLE_ADMIN:
                $this->redirect('/admin/dashboard');
                break;
            case User::ROLE_STAFF:
                $this->redirect('/staff/dashboard');
                break;
            case User::ROLE_RESIDENT:
                $this->redirect('/resident/dashboard');
                break;
            default:
                $this->redirect('/');
        }
    }
    
    /**
     * Profil sayfası
     */
    public function profile(): void {
        $this->requireAuth();
        
        $user = Auth::user();
        $occupancy = $user->getOccupancy();
        
        $this->data['csrf_token'] = $this->generateCSRFToken();
        $this->data['user'] = $user;
        $this->data['occupancy'] = $occupancy;
        
        $this->view('auth.profile', $this->data);
    }
    
    /**
     * Profil güncelleme
     */
    public function updateProfile(): void {
        $this->requireAuth();
        
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/profile', 'error', 'Geçersiz istek.');
        }
        
        $user = Auth::user();
        $user->full_name = trim($this->input('full_name', $user->full_name));
        $user->phone = trim($this->input('phone', $user->phone));
        
        // Şifre değişikliği
        $currentPassword = $this->input('current_password');
        $newPassword = $this->input('new_password');
        $confirmPassword = $this->input('confirm_password');
        
        if (!empty($newPassword)) {
            if (!$user->verifyPassword($currentPassword)) {
                $this->redirectWith('/profile', 'error', 'Mevcut şifreniz hatalı.');
            }
            
            if ($newPassword !== $confirmPassword) {
                $this->redirectWith('/profile', 'error', 'Yeni şifreler eşleşmiyor.');
            }
            
            if (strlen($newPassword) < 6) {
                $this->redirectWith('/profile', 'error', 'Şifre en az 6 karakter olmalıdır.');
            }
            
            $user->password = User::hashPassword($newPassword);
        }
        
        if ($user->save()) {
            $this->redirectWith('/profile', 'success', 'Profiliniz başarıyla güncellendi.');
        } else {
            $this->redirectWith('/profile', 'error', 'Profil güncellenirken bir hata oluştu.');
        }
    }
    
    // ==================== API METHODS ====================
    
    /**
     * Bildirimleri getir (API)
     */
    public function getNotifications(): void {
        if (!Auth::check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }
        
        $user = Auth::user();
        $notifications = $user->getNotifications(20);
        
        $this->json(['success' => true, 'data' => $notifications]);
    }
    
    /**
     * Bildirimi okundu işaretle (API)
     */
    public function markNotificationRead(int $id): void {
        if (!Auth::check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }
        
        $db = Database::getInstance();
        $db->update('notifications', ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')], 
            'id = ? AND user_id = ?', [$id, Auth::id()]);
        
        $this->json(['success' => true]);
    }
    
    /**
     * Global arama (API)
     */
    public function search(): void {
        if (!Auth::check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }
        
        $query = trim($this->input('q', ''));
        if (strlen($query) < 2) {
            $this->json(['success' => true, 'data' => []]);
            return;
        }
        
        $results = [];
        $search = '%' . $query . '%';
        $role = Auth::role();
        
        // Talep araması
        if ($role === 'admin' || $role === 'staff') {
            $sql = "SELECT id, ticket_number, title 
                    FROM tickets 
                    WHERE title LIKE ? OR ticket_number LIKE ? 
                    LIMIT 5";
            $tickets = Model::rawQuery($sql, [$search, $search]);
            
            foreach ($tickets as $ticket) {
                $results[] = [
                    'title' => "#{$ticket['ticket_number']} - {$ticket['title']}",
                    'description' => 'Talep',
                    'url' => ($role === 'admin' ? '/admin' : '/staff') . "/tickets/{$ticket['id']}"
                ];
            }
        }
        
        // Kullanıcı araması (sadece admin)
        if ($role === 'admin') {
            $sql = "SELECT id, full_name, email FROM users WHERE full_name LIKE ? OR email LIKE ? LIMIT 5";
            $users = Model::rawQuery($sql, [$search, $search]);
            
            foreach ($users as $user) {
                $results[] = [
                    'title' => $user['full_name'],
                    'description' => $user['email'],
                    'url' => "/admin/users/{$user['id']}/edit"
                ];
            }
        }
        
        $this->json(['success' => true, 'data' => $results]);
    }
}
