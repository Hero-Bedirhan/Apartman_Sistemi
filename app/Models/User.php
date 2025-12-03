<?php
/**
 * User Model
 * Kullanıcı işlemleri
 */

require_once __DIR__ . '/Model.php';

class User extends Model {
    protected static string $table = 'users';
    
    protected array $fillable = [
        'full_name', 'email', 'password', 'phone', 'role', 
        'profile_image', 'is_active', 'email_verified_at', 
        'last_login_at', 'remember_token'
    ];
    
    protected array $hidden = ['password', 'remember_token'];
    
    // Rol sabitleri
    const ROLE_ADMIN = 'admin';
    const ROLE_STAFF = 'staff';
    const ROLE_RESIDENT = 'resident';
    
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
        $sql = "SELECT o.*, a.door_number, a.floor_number, a.type as apartment_type,
                       b.block_name
                FROM occupancy o
                JOIN apartments a ON o.apartment_id = a.id
                JOIN blocks b ON a.block_id = b.id
                WHERE o.user_id = ? AND o.is_current = 1
                LIMIT 1";
        
        return self::rawQuerySingle($sql, [$this->id]);
    }
    
    /**
     * Kullanıcının tüm taleplerini getir
     */
    public function getTickets(int $limit = 10): array {
        $sql = "SELECT t.*, c.name as category_name, c.icon as category_icon,
                       a.door_number, b.block_name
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
                       u.full_name as requester_name, a.door_number, b.block_name
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE t.assigned_to = ? AND t.status NOT IN ('closed')
                ORDER BY 
                    CASE t.priority 
                        WHEN 'urgent' THEN 1 
                        WHEN 'high' THEN 2 
                        WHEN 'medium' THEN 3 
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
                'data' => $notif['data'] ?? null,
                'is_read' => (bool)($notif['is_read'] ?? 0),
                'read_at' => $notif['read_at'] ?? null,
                'created_at' => $notif['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => $notif['updated_at'] ?? null,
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
        return self::whereMultiple(['role' => self::ROLE_STAFF, 'is_active' => 1]);
    }
    
    /**
     * Personel performans istatistikleri
     */
    public function getPerformanceStats(): array {
        $sql = "SELECT 
                    COUNT(*) as total_tickets,
                    SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_tickets,
                    AVG(CASE WHEN closed_at IS NOT NULL 
                        THEN TIMESTAMPDIFF(HOUR, created_at, closed_at) 
                        ELSE NULL END) as avg_resolution_hours,
                    AVG(satisfaction_score) as avg_satisfaction
                FROM tickets 
                WHERE assigned_to = ?";
        
        return self::rawQuerySingle($sql, [$this->id]) ?? [];
    }
    
    /**
     * Son giriş zamanını güncelle
     */
    public function updateLastLogin(): void {
        $this->last_login_at = date('Y-m-d H:i:s');
        $this->save();
    }
}
