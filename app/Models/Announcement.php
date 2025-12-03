<?php
/**
 * Announcement Model
 * Duyuru işlemleri
 */

require_once __DIR__ . '/Model.php';

class Announcement extends Model {
    protected static string $table = 'announcements';
    
    protected array $fillable = [
        'user_id', 'title', 'content', 'type', 'target_blocks', 
        'is_active', 'publish_at', 'expire_at'
    ];
    
    // Tip sabitleri
    const TYPE_INFO = 'info';
    const TYPE_WARNING = 'warning';
    const TYPE_URGENT = 'urgent';
    const TYPE_MAINTENANCE = 'maintenance';
    
    /**
     * Duyuru oluşturan kullanıcı
     */
    public function getAuthor(): ?array {
        $sql = "SELECT * FROM users WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->user_id]);
    }
    
    /**
     * Tip adını Türkçe getir
     */
    public function getTypeName(): string {
        $types = [
            self::TYPE_INFO => 'Bilgi',
            self::TYPE_WARNING => 'Uyarı',
            self::TYPE_URGENT => 'Acil',
            self::TYPE_MAINTENANCE => 'Bakım'
        ];
        return $types[$this->type] ?? 'Bilinmiyor';
    }
    
    /**
     * Tip badge rengi
     */
    public function getTypeBadgeClass(): string {
        $classes = [
            self::TYPE_INFO => 'bg-info',
            self::TYPE_WARNING => 'bg-warning',
            self::TYPE_URGENT => 'bg-danger',
            self::TYPE_MAINTENANCE => 'bg-secondary'
        ];
        return $classes[$this->type] ?? 'bg-secondary';
    }
    
    /**
     * Aktif duyuruları getir
     */
    public static function getActiveAnnouncements(?int $blockId = null): array {
        $now = date('Y-m-d H:i:s');
        
        $sql = "SELECT a.*, u.full_name as author_name
                FROM announcements a
                JOIN users u ON a.user_id = u.id
                WHERE a.is_active = 1 
                  AND (a.publish_at IS NULL OR a.publish_at <= ?)
                  AND (a.expire_at IS NULL OR a.expire_at >= ?)";
        
        $params = [$now, $now];
        
        if ($blockId) {
            $sql .= " AND (a.target_blocks IS NULL OR JSON_CONTAINS(a.target_blocks, ?))";
            $params[] = json_encode((string)$blockId);
        }
        
        $sql .= " ORDER BY a.type = 'urgent' DESC, a.publish_at DESC";
        
        return self::rawQuery($sql, $params);
    }
    
    /**
     * Son X duyuruyu getir
     */
    public static function getLatest(int $limit = 5): array {
        $sql = "SELECT a.*, u.full_name as author_name
                FROM announcements a
                JOIN users u ON a.user_id = u.id
                WHERE a.is_active = 1
                ORDER BY a.created_at DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$limit]);
    }
}
