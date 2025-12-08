<?php
/**
 * Auth Controller
 * Kimlik doğrulama işlemleri
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Occupancy.php';
require_once __DIR__ . '/../Models/Block.php';
require_once __DIR__ . '/../Models/Apartment.php';

class AuthController extends Controller {
    
    /**
     * Kayıt ol sayfası
     */
    public function registerForm(): void {
        if (Auth::check()) {
            $this->redirectToDashboard();
        }
        
        $this->data['csrf_token'] = $this->generateCSRFToken();
        $this->data['errors'] = [];
        $this->data['old'] = [];
        $this->view('auth.register', $this->data);
    }
    
    /**
     * Kayıt işlemi
     */
    public function register(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/register', 'error', 'Geçersiz istek. Lütfen tekrar deneyin.');
        }
        
        $errors = [];
        $old = [];
        
        // Form verilerini al
        $fullName = trim($this->input('full_name', ''));
        $email = trim($this->input('email', ''));
        $phone = trim($this->input('phone', ''));
        $password = $this->input('password', '');
        $passwordConfirm = $this->input('password_confirm', '');
        $role = $this->input('role', '');
        $terms = $this->input('terms');
        
        // Eski değerleri sakla (view dosyasındaki anahtar isimleriyle uyumlu)
        $old = [
            'full_name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'role' => $role
        ];
        
        // Validasyon
        if (empty($fullName)) {
            $errors['full_name'] = 'Ad ve soyad zorunludur.';
        } elseif (strlen($fullName) < 3) {
            $errors['full_name'] = 'Ad ve soyad en az 3 karakter olmalıdır.';
        }
        
        if (empty($email)) {
            $errors['email'] = 'E-posta zorunludur.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Geçerli bir e-posta adresi giriniz.';
        } elseif (User::first('email', $email)) {
            $errors['email'] = 'Bu e-posta adresi zaten kayıtlı.';
        }
        
        if (empty($phone)) {
            $errors['phone'] = 'Telefon numarası zorunludur.';
        }
        
        if (empty($role)) {
            $errors['role'] = 'Rol seçimi zorunludur.';
        }
        
        if (empty($password)) {
            $errors['password'] = 'Şifre zorunludur.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Şifre en az 8 karakter olmalıdır.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors['password'] = 'Şifre en az 1 büyük harf içermelidir.';
        } elseif (!preg_match('/[a-z]/', $password)) {
            $errors['password'] = 'Şifre en az 1 küçük harf içermelidir.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Şifre en az 1 rakam içermelidir.';
        }
        
        if ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Şifreler eşleşmiyor.';
        }
        
        if (empty($terms)) {
            $errors['terms'] = 'Hizmet şartlarını kabul etmelisiniz.';
        }
        
        // Sakin için ek validasyon
        if ($role === 'resident') {
            $occupancyType = $this->input('occupancy_type', '');
            $blockId = $this->input('block_id', '');
            $apartmentNumber = $this->input('apartment_number', '');
            
            $old['occupancy_type'] = $occupancyType;
            $old['block_id'] = $blockId;
            $old['apartment_number'] = $apartmentNumber;
            
            if (empty($occupancyType)) {
                $errors['occupancy_type'] = 'Oturma durumu seçimi zorunludur.';
            }
            
            if (empty($blockId)) {
                $errors['block_id'] = 'Blok numarası zorunludur.';
            }
            
            if (empty($apartmentNumber)) {
                $errors['apartment_number'] = 'Daire numarası zorunludur.';
            }
        }
        
        // Hata varsa formu geri göster
        if (!empty($errors)) {
            $this->data['csrf_token'] = $this->generateCSRFToken();
            $this->data['errors'] = $errors;
            $this->data['old'] = $old;
            $this->view('auth.register', $this->data);
            return;
        }
        
        // Yeni kullanıcı oluştur
        $user = new User();
        $user->full_name = $fullName;
        $user->email = $email;
        $user->phone = $phone;
        $user->password = User::hashPassword($password);
        $user->role = $role;
        $user->is_active = true; // Otomatik aktif
        
        if ($user->save()) {
            // Sakin için oturma bilgilerini kaydet
            if ($role === 'resident') {
                $occupancy = new Occupancy();
                $occupancy->user_id = $user->id;
                $occupancy->type = $this->input('occupancy_type', '');
                $occupancy->start_date = date('Y-m-d');
                $occupancy->is_current = true; // Aktif oturum
                
                // Blok ve daire bilgilerini al
                $block = Block::first('number', $blockId);
                if ($block) {
                    $occupancy->block_id = $block->id;
                    
                    // Daire bilgisini al
                    $apartments = Apartment::whereMultiple([
                        'block_id' => $block->id,
                        'number' => $apartmentNumber
                    ]);
                    if (!empty($apartments)) {
                        $occupancy->apartment_id = $apartments[0]->id;
                    }
                }
                
                $occupancy->save();
            }
            
            $this->redirectWith('/login', 'success', 
                'Kayıt başarılı! Şimdi giriş yapabilirsiniz.');
        } else {
            $this->redirectWith('/register', 'error', 'Kayıt sırasında bir hata oluştu. Lütfen tekrar deneyin.');
        }
    }
    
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
            case 'personel':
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
    public function markNotificationRead(int $id = null): void {
        if (!Auth::check()) {
            $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
            return;
        }
        
        // POST body'den notification_id al veya URL parametreden al
        if ($id === null) {
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['notification_id'] ?? null;
        }
        
        if (!$id) {
            $this->json(['success' => false, 'message' => 'Notification ID required'], 400);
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
        if ($role === 'admin' || $role === 'personel') {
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
            $sql = "SELECT id, name as full_name, email FROM users WHERE name LIKE ? OR email LIKE ? LIMIT 5";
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
