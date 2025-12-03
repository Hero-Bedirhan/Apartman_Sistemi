<?php
/**
 * Ticket Model
 * Talep/Şikayet işlemleri
 */

require_once __DIR__ . '/Model.php';

class Ticket extends Model {
    protected static string $table = 'tickets';
    
    protected array $fillable = [
        'ticket_number', 'user_id', 'apartment_id', 'category_id', 'assigned_to',
        'title', 'description', 'priority', 'status', 'is_public', 'location_detail',
        'satisfaction_score', 'satisfaction_comment', 'resolved_at', 'closed_at', 'sla_deadline'
    ];
    
    // Durum sabitleri
    const STATUS_NEW = 'new';
    const STATUS_ASSIGNED = 'assigned';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_PENDING = 'pending';
    const STATUS_RESOLVED = 'resolved';
    const STATUS_CLOSED = 'closed';
    
    // Öncelik sabitleri
    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';
    const PRIORITY_URGENT = 'urgent';
    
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
        $sql = "SELECT a.*, b.block_name 
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                WHERE a.id = ?";
        return self::rawQuerySingle($sql, [$this->apartment_id]);
    }
    
    /**
     * Talep tarihçesi (Aksiyonlar)
     */
    public function getActions(): array {
        $sql = "SELECT ta.*, u.full_name as user_name
                FROM ticket_actions ta
                JOIN users u ON ta.user_id = u.id
                WHERE ta.ticket_id = ?
                ORDER BY ta.created_at ASC";
        
        return self::rawQuery($sql, [$this->id]);
    }
    
    /**
     * Talep ekleri
     */
    public function getAttachments(): array {
        $sql = "SELECT * FROM ticket_attachments WHERE ticket_id = ? ORDER BY created_at ASC";
        return self::rawQuery($sql, [$this->id]);
    }
    
    /**
     * Aksiyon ekle
     */
    public function addAction(int $userId, string $actionType, ?string $oldValue = null, ?string $newValue = null, ?string $description = null, bool $isInternal = false): int {
        $db = Database::getInstance();
        return $db->insert('ticket_actions', [
            'ticket_id' => $this->id,
            'user_id' => $userId,
            'action_type' => $actionType,
            'old_value' => $oldValue,
            'new_value' => $newValue,
            'description' => $description,
            'is_internal' => $isInternal ? 1 : 0
        ]);
    }
    
    /**
     * Durum değiştir
     */
    public function changeStatus(string $newStatus, int $userId, ?string $description = null): bool {
        $oldStatus = $this->status;
        $this->status = $newStatus;
        
        // Çözüldü/Kapandı durumları için tarih güncelle
        if ($newStatus === self::STATUS_RESOLVED && !$this->resolved_at) {
            $this->resolved_at = date('Y-m-d H:i:s');
        }
        if ($newStatus === self::STATUS_CLOSED && !$this->closed_at) {
            $this->closed_at = date('Y-m-d H:i:s');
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
        
        if ($this->status === self::STATUS_NEW) {
            $this->status = self::STATUS_ASSIGNED;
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
        $this->satisfaction_score = $score;
        $this->satisfaction_comment = $comment;
        
        if ($this->status === self::STATUS_RESOLVED) {
            $this->status = self::STATUS_CLOSED;
            $this->closed_at = date('Y-m-d H:i:s');
        }
        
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
        $db = Database::getInstance();
        return $db->insert('notifications', [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => json_encode(['ticket_id' => $this->id])
        ]);
    }
    
    /**
     * Durum adını Türkçe getir
     */
    public function getStatusName(): string {
        $statuses = [
            self::STATUS_NEW => 'Yeni',
            self::STATUS_ASSIGNED => 'Atandı',
            self::STATUS_IN_PROGRESS => 'İşlemde',
            self::STATUS_PENDING => 'Beklemede',
            self::STATUS_RESOLVED => 'Çözüldü',
            self::STATUS_CLOSED => 'Kapandı'
        ];
        return $statuses[$this->status] ?? 'Bilinmiyor';
    }
    
    /**
     * Durum badge rengi
     */
    public function getStatusBadgeClass(): string {
        $classes = [
            self::STATUS_NEW => 'bg-primary',
            self::STATUS_ASSIGNED => 'bg-info',
            self::STATUS_IN_PROGRESS => 'bg-warning',
            self::STATUS_PENDING => 'bg-secondary',
            self::STATUS_RESOLVED => 'bg-success',
            self::STATUS_CLOSED => 'bg-dark'
        ];
        return $classes[$this->status] ?? 'bg-secondary';
    }
    
    /**
     * Öncelik adını Türkçe getir
     */
    public function getPriorityName(): string {
        $priorities = [
            self::PRIORITY_LOW => 'Düşük',
            self::PRIORITY_MEDIUM => 'Orta',
            self::PRIORITY_HIGH => 'Yüksek',
            self::PRIORITY_URGENT => 'Acil'
        ];
        return $priorities[$this->priority] ?? 'Bilinmiyor';
    }
    
    /**
     * Öncelik badge rengi
     */
    public function getPriorityBadgeClass(): string {
        $classes = [
            self::PRIORITY_LOW => 'bg-secondary',
            self::PRIORITY_MEDIUM => 'bg-primary',
            self::PRIORITY_HIGH => 'bg-warning',
            self::PRIORITY_URGENT => 'bg-danger'
        ];
        return $classes[$this->priority] ?? 'bg-secondary';
    }
    
    /**
     * SLA aşıldı mı?
     */
    public function isSLABreached(): bool {
        if ($this->closed_at) {
            return strtotime($this->closed_at) > strtotime($this->sla_deadline);
        }
        return time() > strtotime($this->sla_deadline);
    }
    
    /**
     * Kalan SLA süresi (saat)
     */
    public function getRemainingHours(): ?int {
        if ($this->closed_at || !$this->sla_deadline) return null;
        
        $diff = strtotime($this->sla_deadline) - time();
        return max(0, floor($diff / 3600));
    }
    
    /**
     * Detaylı talep bilgisi getir
     */
    public static function getWithDetails(int $id): ?array {
        $sql = "SELECT t.*, 
                       c.name as category_name, c.icon as category_icon, c.color as category_color, c.sla_hours,
                       u.full_name as user_name, u.email as user_email, u.phone as user_phone,
                       staff.full_name as assigned_name,
                       a.door_number, a.floor_number, a.type as apartment_type,
                       b.block_name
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
                       c.name as category_name, c.icon as category_icon, c.color as category_color,
                       u.full_name as user_name,
                       staff.full_name as assigned_name,
                       a.door_number, b.block_name
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN users staff ON t.assigned_to = staff.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE {$whereClause}
                ORDER BY 
                    CASE t.priority 
                        WHEN 'urgent' THEN 1 
                        WHEN 'high' THEN 2 
                        WHEN 'medium' THEN 3 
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
                    SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_count,
                    SUM(CASE WHEN status IN ('assigned', 'in_progress') THEN 1 ELSE 0 END) as in_progress_count,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status IN ('resolved', 'closed') THEN 1 ELSE 0 END) as resolved_count,
                    SUM(CASE WHEN priority = 'urgent' AND status NOT IN ('resolved', 'closed') THEN 1 ELSE 0 END) as urgent_count,
                    AVG(CASE WHEN closed_at IS NOT NULL 
                        THEN TIMESTAMPDIFF(HOUR, created_at, closed_at) 
                        ELSE NULL END) as avg_resolution_hours,
                    AVG(satisfaction_score) as avg_satisfaction
                FROM tickets";
        
        return self::rawQuerySingle($sql, []) ?? [];
    }
    
    /**
     * Son X günün talep istatistikleri (Grafik için)
     */
    public static function getDailyStats(int $days = 30): array {
        $sql = "SELECT DATE(created_at) as date,
                       COUNT(*) as total,
                       SUM(CASE WHEN status IN ('resolved', 'closed') THEN 1 ELSE 0 END) as resolved
                FROM tickets
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(created_at)
                ORDER BY date ASC";
        
        return self::rawQuery($sql, [$days]);
    }
}
