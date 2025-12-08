<?php
/**
 * Ticket Model
 * Talep/Şikayet işlemleri
 */

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Notification.php';

class Ticket extends Model {
    protected static string $table = 'tickets';
    
    protected array $fillable = [
        'user_id', 'apartment_id', 'category_id', 'assigned_to',
        'title', 'description', 'priority', 'status', 'attachment', 'response', 'completed_at'
    ];
    
    // Durum sabitleri (Turkish database values)
    const STATUS_BEKLEMEDE = 'beklemede';
    const STATUS_INCELENIYOR = 'inceleniyor';
    const STATUS_DEVAM_EDIYOR = 'devam ediyor';
    const STATUS_TAMAMLANDI = 'tamamlandı';
    const STATUS_IPTAL = 'iptal';
    
    // Öncelik sabitleri (Turkish database values)
    const PRIORITY_DUSUK = 'düşük';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_YUKSEK = 'yüksek';
    const PRIORITY_ACIL = 'acil';
    
    /**
     * Talep oluşturucu kullanıcı
     */
    public function getUser(): ?array {
        $sql = "SELECT * FROM users WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->user_id]);
    }
    
    /**
     * Atanan personel
     */
    public function getAssignedUser(): ?array {
        if (!$this->assigned_to) return null;
        $sql = "SELECT * FROM users WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->assigned_to]);
    }
    
    /**
     * Talep kategorisi
     */
    public function getCategory(): ?array {
        $sql = "SELECT * FROM categories WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->category_id]);
    }
    
    /**
     * Talep dairesi
     */
    public function getApartment(): ?array {
        if (!$this->apartment_id) return null;
        $sql = "SELECT a.*, b.name as block_name 
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                WHERE a.id = ?";
        return self::rawQuerySingle($sql, [$this->apartment_id]);
    }
    
    /**
     * Talep tarihçesi (Aksiyonlar)
     * Note: ticket_actions table doesn't exist in current schema
     */
    public function getActions(): array {
        return [];
    }
    
    /**
     * Talep ekleri
     * Note: ticket_attachments table doesn't exist in current schema
     */
    public function getAttachments(): array {
        return [];
    }
    
    /**
     * Aksiyon ekle
     */
    public function addAction(int $userId, string $actionType, ?string $oldValue = null, ?string $newValue = null, ?string $description = null, bool $isInternal = false): int {
        // Note: ticket_actions table doesn't exist - skip action logging
        return 0;
    }
    
    /**
     * Durum değiştir
     */
    public function changeStatus(string $newStatus, int $userId, ?string $description = null): bool {
        $oldStatus = $this->status;
        $this->status = $newStatus;
        
        // Tamamlandı durumu için tarih güncelle
        if ($newStatus === self::STATUS_TAMAMLANDI && !$this->completed_at) {
            $this->completed_at = date('Y-m-d H:i:s');
        }
        
        if ($this->save()) {
            $this->addAction($userId, 'status_changed', $oldStatus, $newStatus, $description);
            return true;
        }
        
        return false;
    }
    
    /**
     * Personele ata
     */
    public function assignTo(int $staffId, int $assignedBy, ?string $note = null): bool {
        $oldAssignee = $this->assigned_to;
        $this->assigned_to = $staffId;
        
        if ($this->status === self::STATUS_BEKLEMEDE) {
            $this->status = self::STATUS_INCELENIYOR;
        }
        
        if ($this->save()) {
            $this->addAction($assignedBy, 'assigned', $oldAssignee, $staffId, $note);
            
            // Personele bildirim gönder
            $this->createNotification($staffId, 'ticket_assigned', 'Yeni Görev Atandı', 
                "Size yeni bir görev atandı: {$this->title}");
            
            return true;
        }
        
        return false;
    }
    
    /**
     * Puanlama yap
     */
    public function rate(int $score, ?string $comment = null, int $userId = null): bool {
        // Note: satisfaction_score and satisfaction_comment columns don't exist in current schema
        // This functionality would need to be implemented with a separate ratings table
        
        if ($this->save()) {
            $this->addAction($userId ?? $this->user_id, 'rated', null, $score, $comment);
            return true;
        }
        
        return false;
    }
    
    /**
     * Bildirim oluştur
     */
    protected function createNotification(int $userId, string $type, string $title, string $message): int {
        // Kullanıcının rolüne göre doğru linki belirle
        $user = User::find($userId);
        $role = $user['role'] ?? 'resident';
        $link = "/{$role}/tickets/{$this->id}";
        
        return Notification::createNotification($userId, $type, $title, $message, $link);
    }
    
    /**
     * Durum adını Türkçe getir
     */
    public function getStatusName(): string {
        $statuses = [
            self::STATUS_BEKLEMEDE => 'Beklemede',
            self::STATUS_INCELENIYOR => 'İnceleniyor',
            self::STATUS_DEVAM_EDIYOR => 'Devam Ediyor',
            self::STATUS_TAMAMLANDI => 'Tamamlandı',
            self::STATUS_IPTAL => 'İptal'
        ];
        return $statuses[$this->status] ?? 'Bilinmiyor';
    }
    
    /**
     * Durum badge rengi
     */
    public function getStatusBadgeClass(): string {
        $classes = [
            self::STATUS_BEKLEMEDE => 'bg-primary',
            self::STATUS_INCELENIYOR => 'bg-info',
            self::STATUS_DEVAM_EDIYOR => 'bg-warning',
            self::STATUS_TAMAMLANDI => 'bg-success',
            self::STATUS_IPTAL => 'bg-dark'
        ];
        return $classes[$this->status] ?? 'bg-secondary';
    }
    
    /**
     * Öncelik adını Türkçe getir
     */
    public function getPriorityName(): string {
        $priorities = [
            self::PRIORITY_DUSUK => 'Düşük',
            self::PRIORITY_NORMAL => 'Normal',
            self::PRIORITY_YUKSEK => 'Yüksek',
            self::PRIORITY_ACIL => 'Acil'
        ];
        return $priorities[$this->priority] ?? 'Bilinmiyor';
    }
    
    /**
     * Öncelik badge rengi
     */
    public function getPriorityBadgeClass(): string {
        $classes = [
            self::PRIORITY_DUSUK => 'bg-secondary',
            self::PRIORITY_NORMAL => 'bg-primary',
            self::PRIORITY_YUKSEK => 'bg-warning',
            self::PRIORITY_ACIL => 'bg-danger'
        ];
        return $classes[$this->priority] ?? 'bg-secondary';
    }
    
    /**
     * SLA aşıldı mı?
     * Note: SLA functionality not implemented in current schema
     */
    public function isSLABreached(): bool {
        return false;
    }
    
    /**
     * Kalan SLA süresi (saat)
     * Note: SLA functionality not implemented in current schema
     */
    public function getRemainingHours(): ?int {
        return null;
    }
    
    /**
     * Detaylı talep bilgisi getir
     */
    public static function getWithDetails(int $id): ?array {
        $sql = "SELECT t.*, 
                       CONCAT('T-', LPAD(t.id, 6, '0')) as ticket_number,
                       c.name as category_name, c.icon as category_icon, c.color as category_color,
                       u.name as user_name, u.email as user_email, u.phone as user_phone,
                       staff.name as assigned_name,
                       a.apartment_number, a.floor as floor_number, a.type as apartment_type,
                       b.name as block_name
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN users staff ON t.assigned_to = staff.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE t.id = ?";
        
        return self::rawQuerySingle($sql, [$id]);
    }
    
    /**
     * Tüm talepleri filtreli getir
     */
    public static function getFiltered(array $filters = [], int $limit = 50, int $offset = 0): array {
        $where = ['1=1'];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = 't.status = ?';
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['category_id'])) {
            $where[] = 't.category_id = ?';
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['priority'])) {
            $where[] = 't.priority = ?';
            $params[] = $filters['priority'];
        }
        
        if (!empty($filters['assigned_to'])) {
            $where[] = 't.assigned_to = ?';
            $params[] = $filters['assigned_to'];
        }
        
        if (!empty($filters['block_id'])) {
            $where[] = 'a.block_id = ?';
            $params[] = $filters['block_id'];
        }
        
        if (!empty($filters['user_id'])) {
            $where[] = 't.user_id = ?';
            $params[] = $filters['user_id'];
        }
        
        if (!empty($filters['is_public'])) {
            $where[] = 't.is_public = 1';
        }
        
        if (!empty($filters['search'])) {
            $where[] = '(t.title LIKE ? OR t.description LIKE ? OR t.ticket_number LIKE ?)';
            $search = '%' . $filters['search'] . '%';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }
        
        $whereClause = implode(' AND ', $where);
        
        $sql = "SELECT t.*, 
                       CONCAT('T-', LPAD(t.id, 6, '0')) as ticket_number,
                       c.name as category_name, c.icon as category_icon, c.color as category_color,
                       u.name as user_name,
                       staff.name as assigned_name,
                       a.apartment_number, b.name as block_name,
                       (t.apartment_id IS NULL OR t.apartment_id = 0) as is_public
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN users staff ON t.assigned_to = staff.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE {$whereClause}
                ORDER BY 
                    CASE t.priority 
                        WHEN 'acil' THEN 1 
                        WHEN 'yüksek' THEN 2 
                        WHEN 'normal' THEN 3 
                        ELSE 4 
                    END,
                    t.created_at DESC
                LIMIT ? OFFSET ?";
        
        $params[] = $limit;
        $params[] = $offset;
        
        return self::rawQuery($sql, $params);
    }
    
    /**
     * Dashboard istatistikleri
     */
    public static function getDashboardStats(): array {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'beklemede' THEN 1 ELSE 0 END) as new_count,
                    SUM(CASE WHEN status = 'beklemede' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status IN ('inceleniyor', 'devam ediyor') THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN status = 'tamamlandı' THEN 1 ELSE 0 END) as resolved_count,
                    SUM(CASE WHEN status = 'iptal' THEN 1 ELSE 0 END) as iptal_count,
                    SUM(CASE WHEN priority = 'acil' AND status NOT IN ('tamamlandı', 'iptal') THEN 1 ELSE 0 END) as urgent_count,
                    AVG(CASE WHEN completed_at IS NOT NULL 
                        THEN TIMESTAMPDIFF(HOUR, created_at, completed_at) 
                        ELSE NULL END) as avg_resolution_hours
                FROM tickets";
        
        return self::rawQuerySingle($sql, []) ?? [];
    }
    
    /**
     * Son X günün talep istatistikleri (Grafik için)
     */
    public static function getDailyStats(int $days = 30): array {
        $sql = "SELECT DATE(created_at) as date,
                       COUNT(*) as total,
                       SUM(CASE WHEN status = 'tamamlandı' THEN 1 ELSE 0 END) as tamamlandi
                FROM tickets
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(created_at)
                ORDER BY date ASC";
        
        return self::rawQuery($sql, [$days]);
    }
}
