<?php
/**
 * User Model
 * Kullanıcı işlemleri
 */

require_once __DIR__ . '/Model.php';

class User extends Model {
    protected static string $table = 'users';
    
    protected array $fillable = [
        'name', 'email', 'password', 'phone', 'role', 
        'profile_photo', 'status', 'email_verified_at', 
        'last_login_at', 'remember_token'
    ];
    
    protected array $hidden = ['password', 'remember_token'];
    
    // Rol sabitleri
    const ROLE_ADMIN = 'admin';
    const ROLE_STAFF = 'personel';
    const ROLE_RESIDENT = 'sakin';
    
    /**
     * Email ile kullanıcı bul
     */
    public static function findByEmail(string $email): ?self {
        return self::first('email', $email);
    }
    
    /**
     * Şifre doğrulama
     */
    public function verifyPassword(string $password): bool {
        return password_verify($password, $this->password);
    }
    
    /**
     * Şifre hash'le
     */
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Kullanıcı admin mi?
     */
    public function isAdmin(): bool {
        return $this->role === self::ROLE_ADMIN;
    }
    
    /**
     * Kullanıcı personel mi?
     */
    public function isStaff(): bool {
        return $this->role === self::ROLE_STAFF;
    }
    
    /**
     * Kullanıcı site sakini mi?
     */
    public function isResident(): bool {
        return $this->role === self::ROLE_RESIDENT;
    }
    
    /**
     * Rol adını Türkçe getir
     */
    public function getRoleName(): string {
        $roles = [
            self::ROLE_ADMIN => 'Yönetici',
            self::ROLE_STAFF => 'Personel',
            self::ROLE_RESIDENT => 'Site Sakini'
        ];
        return $roles[$this->role] ?? 'Bilinmiyor';
    }
    
    /**
     * Kullanıcının oturduğu daire bilgisi
     */
    public function getOccupancy(): ?array {
        $sql = "SELECT o.*, a.apartment_number, a.floor, a.type as apartment_type,
                       b.name as block_name
                FROM occupancies o
                JOIN apartments a ON o.apartment_id = a.id
                JOIN blocks b ON a.block_id = b.id
                WHERE o.user_id = ? AND o.end_date IS NULL
                LIMIT 1";
        
        return self::rawQuerySingle($sql, [$this->id]);
    }
    
    /**
     * Kullanıcının tüm taleplerini getir
     */
    public function getTickets(int $limit = 10): array {
        $sql = "SELECT t.*, c.name as category_name, c.icon as category_icon,
                       a.apartment_number, b.name as block_name
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE t.user_id = ?
                ORDER BY t.created_at DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$this->id, $limit]);
    }
    
    /**
     * Kullanıcıya atanan talepleri getir (Personel için)
     */
    public function getAssignedTickets(int $limit = 10): array {
        $sql = "SELECT t.*, c.name as category_name, c.icon as category_icon,
                       u.name as requester_name, a.apartment_number, b.name as block_name
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE t.assigned_to = ? AND t.status NOT IN ('tamamlandı', 'iptal')
                ORDER BY 
                    CASE t.priority 
                        WHEN 'acil' THEN 1 
                        WHEN 'yüksek' THEN 2 
                        WHEN 'normal' THEN 3 
                        ELSE 4 
                    END,
                    t.created_at DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$this->id, $limit]);
    }
    
    /**
     * Kullanıcının okunmamış bildirim sayısı
     */
    public function getUnreadNotificationCount(): int {
        $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
        $result = self::rawQuerySingle($sql, [$this->id]);
        return (int) $result['count'];
    }
    
    /**
     * Kullanıcının bildirimlerini getir
     */
    public function getNotifications(int $limit = 20): array {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        
        $notifications = self::rawQuery($sql, [$this->id, $limit]);
        
        // Bildirimleri güvenli hale getir
        return $this->formatNotifications($notifications);
    }
    
    /**
     * Bildirimleri güvenli formatta döndür
     */
    private function formatNotifications(array $notifications): array {
        return array_map(function($notif) {
            return [
                'id' => $notif['id'] ?? null,
                'user_id' => $notif['user_id'] ?? null,
                'type' => $notif['type'] ?? 'default',
                'title' => $notif['title'] ?? 'Bildirim',
                'message' => $notif['message'] ?? '',
                'link' => $notif['link'] ?? null,
                'is_read' => (bool)($notif['is_read'] ?? 0),
                'read_at' => $notif['read_at'] ?? null,
                'created_at' => $notif['created_at'] ?? date('Y-m-d H:i:s'),
            ];
        }, $notifications);
    }
    
    /**
     * Tüm personelleri getir
     */
    public static function getStaffMembers(): array {
        return self::where('role', self::ROLE_STAFF);
    }
    
    /**
     * Aktif personelleri getir
     */
    public static function getActiveStaffMembers(): array {
        return self::whereMultiple(['role' => self::ROLE_STAFF, 'status' => 'aktif']);
    }
    
    /**
     * Personel performans istatistikleri
     */
    public function getPerformanceStats(): array {
        $sql = "SELECT 
                    COUNT(*) as total_tickets,
                    SUM(CASE WHEN status = 'tamamlandı' THEN 1 ELSE 0 END) as closed_tickets,
                    AVG(CASE WHEN completed_at IS NOT NULL 
                        THEN TIMESTAMPDIFF(HOUR, created_at, completed_at) 
                        ELSE NULL END) as avg_resolution_hours
                FROM tickets 
                WHERE assigned_to = ?";
        
        return self::rawQuerySingle($sql, [$this->id]) ?? [];
    }
    
    /**
     * Son giriş zamanını güncelle
     * Note: last_login_at column doesn't exist in current schema
     */
    public function updateLastLogin(): void {
        // Skip - column doesn't exist
        return;
    }
    
    /**
     * Magic getter - Veritabanı field isimleri ile kod arasındaki uyumsuzlukları çözmek için
     */
    public function __get(string $name) {
        // full_name istendi ama veritabanında 'name' var
        if ($name === 'full_name') {
            return $this->attributes['name'] ?? null;
        }
        // is_active istendi ama veritabanında 'status' var
        if ($name === 'is_active') {
            return ($this->attributes['status'] ?? 'pasif') === 'aktif';
        }
        // profile_image istendi ama veritabanında 'profile_photo' var
        if ($name === 'profile_image') {
            return $this->attributes['profile_photo'] ?? null;
        }
        return parent::__get($name);
    }
    
    /**
     * Magic setter - Veritabanı field isimleri ile kod arasındaki uyumsuzlukları çözmek için
     */
    public function __set(string $name, $value): void {
        // full_name set edildi ama veritabanına 'name' olarak kaydet
        if ($name === 'full_name') {
            $this->attributes['name'] = $value;
            return;
        }
        // is_active set edildi ama veritabanına 'status' olarak kaydet
        if ($name === 'is_active') {
            $this->attributes['status'] = $value ? 'aktif' : 'pasif';
            return;
        }
        // profile_image set edildi ama veritabanına 'profile_photo' olarak kaydet
        if ($name === 'profile_image') {
            $this->attributes['profile_photo'] = $value;
            return;
        }
        parent::__set($name, $value);
    }
}
