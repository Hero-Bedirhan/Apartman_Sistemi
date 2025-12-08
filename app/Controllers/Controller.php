<?php
/**
 * Base Controller
 * Temel controller sınıfı
 */

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../Session.php';

abstract class Controller {
    protected array $data = [];
    
    public function __construct() {
        Session::start();
        $this->data['auth'] = Auth::user();
        $this->data['isLoggedIn'] = Auth::check();
        $this->data['flash'] = [
            'success' => Session::getFlash('success'),
            'error' => Session::getFlash('error'),
            'warning' => Session::getFlash('warning'),
            'info' => Session::getFlash('info')
        ];
    }
    
    /**
     * View render et
     */
    protected function view(string $view, array $data = []): void {
        $data = array_merge($this->data, $data);
        extract($data);
        
        $viewPath = __DIR__ . '/../../resources/views/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            die("View not found: {$view}");
        }
        
        require $viewPath;
    }
    
    /**
     * JSON yanıt döndür
     */
    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    /**
     * Yönlendirme
     */
    protected function redirect(string $url): void {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Flash mesaj ile yönlendirme
     */
    protected function redirectWith(string $url, string $type, string $message): void {
        Session::flash($type, $message);
        $this->redirect($url);
    }
    
    /**
     * POST verisi al
     */
    protected function input(string $key, $default = null) {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    /**
     * Tüm POST verisini al
     */
    protected function all(): array {
        return array_merge($_GET, $_POST);
    }
    
    /**
     * Dosya al
     */
    protected function file(string $key): ?array {
        return $_FILES[$key] ?? null;
    }
    
    /**
     * Giriş zorunluluğu kontrolü
     */
    protected function requireAuth(): void {
        if (!Auth::check()) {
            $this->redirectWith('/login', 'error', 'Bu sayfaya erişmek için giriş yapmalısınız.');
        }
    }
    
    /**
     * Admin rolü kontrolü
     */
    protected function requireAdmin(): void {
        $this->requireAuth();
        if (!Auth::isAdmin()) {
            $this->redirectWith('/', 'error', 'Bu sayfaya erişim yetkiniz bulunmamaktadır.');
        }
    }
    
    /**
     * Personel veya Admin rolü kontrolü
     */
    protected function requireStaffOrAdmin(): void {
        $this->requireAuth();
        $role = Auth::role();
        if ($role !== 'admin' && $role !== 'personel') {
            $this->redirectWith('/', 'error', 'Bu sayfaya erişim yetkiniz bulunmamaktadır.');
        }
    }
    
    /**
     * CSRF token oluştur
     */
    protected function generateCSRFToken(): string {
        $token = bin2hex(random_bytes(32));
        Session::set('csrf_token', $token);
        return $token;
    }
    
    /**
     * CSRF token doğrula
     */
    protected function validateCSRFToken(): bool {
        $token = $this->input('csrf_token');
        $sessionToken = Session::get('csrf_token');
        
        if (!$token || !$sessionToken || $token !== $sessionToken) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Dosya yükleme
     */
    protected function uploadFile(array $file, string $destination, array $allowedTypes = []): ?string {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        if (!empty($allowedTypes)) {
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedTypes)) {
                return null;
            }
        }
        
        $filename = uniqid() . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $filepath = $destination . '/' . $filename;
        
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $filename;
        }
        
        return null;
    }
}
