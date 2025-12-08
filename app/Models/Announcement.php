<?php
/**
 * Announcement Model
 * Duyuru işlemleri
 */

require_once __DIR__ . '/Model.php';

class Announcement extends Model {
    protected static string $table = 'announcements';
    
    protected array $fillable = [
        'user_id', 'category_id', 'title', 'content', 'priority', 'status',
        'publish_date', 'expire_date', 'attachment'
    ];
    
    // Öncelik sabitleri (priority)
    const PRIORITY_DUSUK = 'düşük';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_YUKSEK = 'yüksek';
    
    // Durum sabitleri (status)
    const STATUS_TASLAK = 'taslak';
    const STATUS_YAYINDA = 'yayında';
    const STATUS_ARSIV = 'arşiv';
    
    /**
     * Duyuru oluşturan kullanıcı
     */
    public function getAuthor(): ?array {
        $sql = "SELECT * FROM users WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->user_id]);
    }
    
    /**
     * Öncelik adını Türkçe getir
     */
    public function getPriorityName(): string {
        $priorities = [
            self::PRIORITY_DUSUK => 'Düşük',
            self::PRIORITY_NORMAL => 'Normal',
            self::PRIORITY_YUKSEK => 'Yüksek'
        ];
        return $priorities[$this->priority] ?? 'Bilinmiyor';
    }
    
    /**
     * Öncelik badge rengi
     */
    public function getPriorityBadgeClass(): string {
        $classes = [
            self::PRIORITY_DUSUK => 'bg-secondary',
            self::PRIORITY_NORMAL => 'bg-info',
            self::PRIORITY_YUKSEK => 'bg-danger'
        ];
        return $classes[$this->priority] ?? 'bg-secondary';
    }
    
    /**
     * Aktif duyuruları getir
     */
    public static function getActiveAnnouncements(?int $blockId = null): array {
        $now = date('Y-m-d H:i:s');
        
        $sql = "SELECT a.*, u.name as author_name
                FROM announcements a
                JOIN users u ON a.user_id = u.id
                WHERE a.status = 'yayında' 
                  AND (a.publish_date IS NULL OR a.publish_date <= ?)
                  AND (a.expire_date IS NULL OR a.expire_date >= ?)";
        
        $params = [$now, $now];
        
        $sql .= " ORDER BY a.priority = 'yüksek' DESC, a.publish_date DESC";
        
        return self::rawQuery($sql, $params);
    }
    
    /**
     * Son X duyuruyu getir
     */
    public static function getLatest(int $limit = 5): array {
        $sql = "SELECT a.*, u.name as author_name
                FROM announcements a
                JOIN users u ON a.user_id = u.id
                WHERE a.status = 'yayında'
                ORDER BY a.created_at DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$limit]);
    }
}
