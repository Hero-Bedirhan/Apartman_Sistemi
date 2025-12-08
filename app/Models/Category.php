<?php
/**
 * Category Model
 * Kategori işlemleri
 */

require_once __DIR__ . '/Model.php';

class Category extends Model {
    protected static string $table = 'categories';
    
    protected array $fillable = [
        'name', 'description', 'type', 'icon', 'color'
    ];
    
    /**
     * Aktif kategorileri getir
     */
    public static function getActiveCategories(): array {
        $sql = "SELECT c.*
                FROM categories c
                ORDER BY c.name";
        
        return self::rawQuery($sql, []);
    }
    
    /**
     * Kategori talep sayısı
     */
    public function getTicketCount(): int {
        $sql = "SELECT COUNT(*) as count FROM tickets WHERE category_id = ?";
        $result = self::rawQuerySingle($sql, [$this->id]);
        return (int) $result['count'];
    }
    
    /**
     * Kategori bazlı istatistikler
     */
    public static function getStatistics(): array {
        $sql = "SELECT c.id, c.name, c.icon, c.color,
                       COUNT(t.id) as total_tickets,
                       SUM(CASE WHEN t.status = 'beklemede' THEN 1 ELSE 0 END) as new_tickets,
                       SUM(CASE WHEN t.status IN ('inceleniyor', 'devam ediyor') THEN 1 ELSE 0 END) as in_progress_tickets,
                       SUM(CASE WHEN t.status = 'tamamlandı' THEN 1 ELSE 0 END) as resolved_tickets,
                       SUM(CASE WHEN t.status = 'iptal' THEN 1 ELSE 0 END) as cancelled_tickets,
                       AVG(CASE WHEN t.completed_at IS NOT NULL 
                           THEN TIMESTAMPDIFF(HOUR, t.created_at, t.completed_at) 
                           ELSE NULL END) as avg_resolution_hours
                FROM categories c
                LEFT JOIN tickets t ON c.id = t.category_id
                GROUP BY c.id
                ORDER BY total_tickets DESC";
        
        return self::rawQuery($sql, []);
    }
    
    /**
     * En çok talep alan kategoriler
     */
    public static function getTopCategories(int $limit = 5): array {
        $sql = "SELECT c.id, c.name, c.icon, c.color, COUNT(t.id) as ticket_count,
                       ROUND(COUNT(t.id) * 100.0 / (SELECT COUNT(*) FROM tickets), 1) as percentage
                FROM categories c
                LEFT JOIN tickets t ON c.id = t.category_id
                GROUP BY c.id
                ORDER BY ticket_count DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$limit]);
    }
    
    /**
     * SLA aşım oranı
     * Note: SLA functionality not implemented in current schema
     */
    public function getSLABreachRate(): float {
        return 0;
    }
}
