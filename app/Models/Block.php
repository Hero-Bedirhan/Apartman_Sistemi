<?php
/**
 * Block Model
 * Blok işlemleri
 */

require_once __DIR__ . '/Model.php';

class Block extends Model {
    protected static string $table = 'blocks';
    
    protected array $fillable = [
        'block_name', 'total_floors', 'description', 'is_active'
    ];
    
    /**
     * Bloğa ait daireleri getir
     */
    public function getApartments(): array {
        $sql = "SELECT * FROM apartments 
                WHERE block_id = ? 
                ORDER BY floor_number, door_number";
        return self::rawQuery($sql, [$this->id]);
    }
    
    /**
     * Aktif blokları getir
     */
    public static function getActiveBlocks(): array {
        return self::where('is_active', 1);
    }
    
    /**
     * Blok istatistikleri
     */
    public function getStats(): array {
        $sql = "SELECT 
                    COUNT(DISTINCT a.id) as total_apartments,
                    COUNT(DISTINCT o.user_id) as total_residents,
                    COUNT(DISTINCT t.id) as total_tickets,
                    SUM(CASE WHEN t.status IN ('new', 'assigned', 'in_progress', 'pending') THEN 1 ELSE 0 END) as open_tickets
                FROM apartments a
                LEFT JOIN occupancy o ON a.id = o.apartment_id AND o.is_current = 1
                LEFT JOIN tickets t ON a.id = t.apartment_id
                WHERE a.block_id = ?";
        
        return self::rawQuerySingle($sql, [$this->id]) ?? [];
    }
    
    /**
     * Blok talep dağılımı (Isı haritası için)
     */
    public static function getTicketHeatmap(): array {
        $sql = "SELECT b.id, b.block_name, 
                       COUNT(t.id) as ticket_count,
                       SUM(CASE WHEN t.status IN ('new', 'assigned', 'in_progress', 'pending') THEN 1 ELSE 0 END) as open_count
                FROM blocks b
                LEFT JOIN apartments a ON b.id = a.block_id
                LEFT JOIN tickets t ON a.id = t.apartment_id
                WHERE b.is_active = 1
                GROUP BY b.id, b.block_name
                ORDER BY ticket_count DESC";
        
        return self::rawQuery($sql, []);
    }
}
