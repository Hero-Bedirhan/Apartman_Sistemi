<?php
/**
 * Apartment Model
 * Daire işlemleri
 */

require_once __DIR__ . '/Model.php';

class Apartment extends Model {
    protected static string $table = 'apartments';
    
    protected array $fillable = [
        'block_id', 'apartment_number', 'floor', 'type', 'area', 'status'
    ];
    
    /**
     * Dairenin bağlı olduğu blok
     */
    public function getBlock(): ?array {
        $sql = "SELECT * FROM blocks WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->block_id]);
    }
    
    /**
     * Dairede oturanlar
     */
    public function getCurrentOccupants(): array {
        $sql = "SELECT o.*, u.name, u.email, u.phone
                FROM occupancies o
                JOIN users u ON o.user_id = u.id
                WHERE o.apartment_id = ? AND o.end_date IS NULL";
        
        return self::rawQuery($sql, [$this->id]);
    }
    
    /**
     * Daire ile ilgili talepler
     */
    public function getTickets(int $limit = 10): array {
        $sql = "SELECT t.*, c.name as category_name, u.name as requester_name
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                WHERE t.apartment_id = ?
                ORDER BY t.created_at DESC
                LIMIT ?";
        
        return self::rawQuery($sql, [$this->id, $limit]);
    }
    
    /**
     * Daire tam adı (Blok + Kat + Daire No)
     */
    public function getFullName(): string {
        $block = $this->getBlock();
        $blockName = $block ? $block['name'] : '';
        return "{$blockName} - Kat {$this->floor} / Daire {$this->apartment_number}";
    }
    
    /**
     * Blok ID'ye göre daireleri getir
     */
    public static function getByBlock(int $blockId): array {
        $sql = "SELECT a.*, 
                       COALESCE(b.name, 'Bilinmeyen Blok') as block_name,
                       a.floor as floor_number,
                       a.area as square_meters,
                       a.type as room_count,
                       IF(a.status = 'dolu', 1, 0) as is_active,
                       0 as is_common_area,
                       GROUP_CONCAT(DISTINCT u.name ORDER BY u.name SEPARATOR ', ') as residents,
                       COUNT(DISTINCT t.id) as ticket_count,
                       SUM(CASE WHEN t.status IN ('beklemede', 'inceleniyor', 'devam ediyor') THEN 1 ELSE 0 END) as open_tickets
                FROM apartments a
                LEFT JOIN blocks b ON a.block_id = b.id
                LEFT JOIN occupancies o ON a.id = o.apartment_id AND o.end_date IS NULL
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN tickets t ON a.id = t.apartment_id
                WHERE a.block_id = ?
                GROUP BY a.id, b.name
                ORDER BY a.floor, a.apartment_number";
        return self::rawQuery($sql, [$blockId]);
    }
    
    /**
     * Tüm daireleri blok bilgisiyle getir
     */
    public static function getAllWithBlock(): array {
        $sql = "SELECT a.*, 
                       COALESCE(b.name, 'Bilinmeyen Blok') as block_name,
                       a.floor as floor_number,
                       a.area as square_meters,
                       a.type as room_count,
                       IF(a.status = 'dolu', 1, 0) as is_active,
                       0 as is_common_area,
                       GROUP_CONCAT(DISTINCT u.name ORDER BY u.name SEPARATOR ', ') as residents,
                       COUNT(DISTINCT t.id) as ticket_count,
                       SUM(CASE WHEN t.status IN ('beklemede', 'inceleniyor', 'devam ediyor') THEN 1 ELSE 0 END) as open_tickets
                FROM apartments a
                LEFT JOIN blocks b ON a.block_id = b.id
                LEFT JOIN occupancies o ON a.id = o.apartment_id AND o.end_date IS NULL
                LEFT JOIN users u ON o.user_id = u.id
                LEFT JOIN tickets t ON a.id = t.apartment_id
                GROUP BY a.id, b.name
                ORDER BY b.name, a.floor, a.apartment_number";
        return self::rawQuery($sql, []);
    }
    
    /**
     * Talep yoğunluğuna göre daire sıralaması
     */
    public static function getByTicketCount(): array {
        $sql = "SELECT a.*, b.name as block_name, COUNT(t.id) as ticket_count
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                LEFT JOIN tickets t ON a.id = t.apartment_id
                GROUP BY a.id
                ORDER BY ticket_count DESC
                LIMIT 20";
        
        return self::rawQuery($sql, []);
    }
}
