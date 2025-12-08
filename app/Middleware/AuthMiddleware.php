<?php
/**
 * Auth Middleware
 * Kimlik doğrulama ara yazılımı
 */

class AuthMiddleware {
    
    /**
     * Kullanıcının giriş yapmış olmasını kontrol eder
     */
    public static function handle(): bool {
        if (!Auth::check()) {
            Session::set('intended_url', $_SERVER['REQUEST_URI']);
            header('Location: /login');
            exit;
        }
        return true;
    }
    
    /**
     * Admin yetkisi kontrolü
     */
    public static function admin(): bool {
        self::handle();
        
        if (!Auth::isAdmin()) {
            header('Location: /');
            exit;
        }
        return true;
    }
    
    /**
     * Staff yetkisi kontrolü
     */
    public static function staff(): bool {
        self::handle();
        
        $role = Auth::role();
        if ($role !== 'personel' && $role !== 'admin') {
            header('Location: /');
            exit;
        }
        return true;
    }
    
    /**
     * Resident yetkisi kontrolü
     */
    public static function resident(): bool {
        self::handle();
        
        if (!Auth::isResident() && !Auth::isAdmin()) {
            header('Location: /');
            exit;
        }
        return true;
    }
    
    /**
     * Misafir kontrolü (giriş yapmamış olmalı)
     */
    public static function guest(): bool {
        if (Auth::check()) {
            header('Location: /');
            exit;
        }
        return true;
    }
}
