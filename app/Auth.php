<?php
/**
 * Auth Service
 * Kimlik doğrulama servisi
 */

require_once __DIR__ . '/Session.php';
require_once __DIR__ . '/Models/User.php';

class Auth {
    private static ?User $user = null;
    
    /**
     * Kullanıcı girişi
     */
    public static function attempt(string $email, string $password): bool {
        $user = User::findByEmail($email);
        
        if (!$user || !$user->is_active) {
            return false;
        }
        
        if (!$user->verifyPassword($password)) {
            return false;
        }
        
        self::login($user);
        return true;
    }
    
    /**
     * Kullanıcıyı oturum açtır
     */
    public static function login(User $user): void {
        Session::regenerate();
        Session::set('user_id', $user->id);
        Session::set('user_role', $user->role);
        
        $user->updateLastLogin();
        self::$user = $user;
    }
    
    /**
     * Oturumu kapat
     */
    public static function logout(): void {
        Session::destroy();
        self::$user = null;
    }
    
    /**
     * Kullanıcı giriş yapmış mı?
     */
    public static function check(): bool {
        return Session::has('user_id');
    }
    
    /**
     * Mevcut kullanıcıyı getir
     */
    public static function user(): ?User {
        if (!self::check()) {
            return null;
        }
        
        if (self::$user === null) {
            self::$user = User::find(Session::get('user_id'));
        }
        
        return self::$user;
    }
    
    /**
     * Kullanıcı ID'si
     */
    public static function id(): ?int {
        return Session::get('user_id');
    }
    
    /**
     * Kullanıcı rolü
     */
    public static function role(): ?string {
        return Session::get('user_role');
    }
    
    /**
     * Admin mi?
     */
    public static function isAdmin(): bool {
        return self::role() === User::ROLE_ADMIN;
    }
    
    /**
     * Personel mi?
     */
    public static function isStaff(): bool {
        return self::role() === User::ROLE_STAFF;
    }
    
    /**
     * Site sakini mi?
     */
    public static function isResident(): bool {
        return self::role() === User::ROLE_RESIDENT;
    }
    
    /**
     * Belirli bir role sahip mi?
     */
    public static function hasRole(string $role): bool {
        return self::role() === $role;
    }
    
    /**
     * Birden fazla rolden birine sahip mi?
     */
    public static function hasAnyRole(array $roles): bool {
        return in_array(self::role(), $roles);
    }
}
