<?php
/**
 * Category Model
 * Kategori işlemleri
 */

require_once __DIR__ . '/Model.php';

class Category extends Model {
    protected static string $table = 'categories';
    
    protected array $fillable = [
        'name', 'description', 'icon', 'color', 'sla_hours', 
        'default_priority', 'auto_assign_to', 'is_active', 'sort_order'
    ];
    
    /**
     * Aktif kategorileri getir
     */
    public static function getActiveCategories(): array {
        $sql = "SELECT c.*, u.full_name as auto_assign_name
                FROM categories c
                LEFT JOIN users u ON c.auto_assign_to = u.id
                WHERE c.is_active = 1
                ORDER BY c.sort_order, c.name";
        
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
        $sql = "SELECT c.id, c.name, c.icon, c.color, c.sla_hours,
                       COUNT(t.id) as total_tickets,
                       SUM(CASE WHEN t.status = 'new' THEN 1 ELSE 0 END) as new_tickets,
                       SUM(CASE WHEN t.status IN ('assigned', 'in_progress') THEN 1 ELSE 0 END) as in_progress_tickets,
                       SUM(CASE WHEN t.status = 'pending' THEN 1 ELSE 0 END) as pending_tickets,
                       SUM(CASE WHEN t.status IN ('resolved', 'closed') THEN 1 ELSE 0 END) as resolved_tickets,
                       AVG(CASE WHEN t.closed_at IS NOT NULL 
                           THEN TIMESTAMPDIFF(HOUR, t.created_at, t.closed_at) 
                           ELSE NULL END) as avg_resolution_hours,
                       AVG(t.satisfaction_score) as avg_satisfaction
                FROM categories c
                LEFT JOIN tickets t ON c.id = t.category_id
                WHERE c.is_active = 1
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
                WHERE c.is_active = 1
                GROUP BY c.id
                ORDER BY ticket_count DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$limit]);
    }
    
    /**
     * SLA aşım oranı
     */
    public function getSLABreachRate(): float {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN 
                        (closed_at IS NOT NULL AND TIMESTAMPDIFF(HOUR, created_at, closed_at) > ?) OR
                        (closed_at IS NULL AND TIMESTAMPDIFF(HOUR, created_at, NOW()) > ?)
                        THEN 1 ELSE 0 END) as breached
                FROM tickets 
                WHERE category_id = ?";
        
        $result = self::rawQuerySingle($sql, [$this->sla_hours, $this->sla_hours, $this->id]);
        
        if ($result['total'] == 0) return 0;
        
        return round(($result['breached'] / $result['total']) * 100, 1);
    }
}
