<?php
/**
 * Block Model
 * Blok işlemleri
 */

require_once __DIR__ . '/Model.php';

class Block extends Model {
    protected static string $table = 'blocks';
    
    protected array $fillable = [
        'name', 'description'
    ];
    
    /**
     * Bloğa ait daireleri getir
     */
    public function getApartments(): array {
        $sql = "SELECT * FROM apartments 
                WHERE block_id = ? 
                ORDER BY floor, apartment_number";
        return self::rawQuery($sql, [$this->id]);
    }
    
    /**
     * Aktif blokları getir
     */
    public static function getActiveBlocks(): array {
        return self::all();
    }
    
    /**
     * Blok istatistikleri
     */
    public function getStats(): array {
        $sql = "SELECT 
                    COUNT(DISTINCT a.id) as total_apartments,
                    COUNT(DISTINCT o.user_id) as total_residents,
                    COUNT(DISTINCT t.id) as total_tickets,
                    SUM(CASE WHEN t.status IN ('beklemede', 'inceleniyor', 'devam ediyor') THEN 1 ELSE 0 END) as open_tickets
                FROM apartments a
                LEFT JOIN occupancies o ON a.id = o.apartment_id AND o.end_date IS NULL
                LEFT JOIN tickets t ON a.id = t.apartment_id
                WHERE a.block_id = ?";
        
        $result = self::rawQuerySingle($sql, [$this->id]);
        
        // Ensure all keys exist with default values
        return [
            'total_apartments' => (int)($result['total_apartments'] ?? 0),
            'total_residents' => (int)($result['total_residents'] ?? 0),
            'total_tickets' => (int)($result['total_tickets'] ?? 0),
            'open_tickets' => (int)($result['open_tickets'] ?? 0)
        ];
    }
    
    /**
     * Blok talep dağılımı (Isı haritası için)
     */
    public static function getTicketHeatmap(): array {
        $sql = "SELECT b.id, b.name as block_name, 
                       COUNT(t.id) as ticket_count,
                       SUM(CASE WHEN t.status IN ('beklemede', 'inceleniyor', 'devam ediyor') THEN 1 ELSE 0 END) as open_count
                FROM blocks b
                LEFT JOIN apartments a ON b.id = a.block_id
                LEFT JOIN tickets t ON a.id = t.apartment_id
                GROUP BY b.id, b.name
                ORDER BY ticket_count DESC";
        
        return self::rawQuery($sql, []);
    }
}
