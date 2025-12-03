<?php
/**
 * Apartment Model
 * Daire işlemleri
 */

require_once __DIR__ . '/Model.php';

class Apartment extends Model {
    protected static string $table = 'apartments';
    
    protected array $fillable = [
        'block_id', 'floor_number', 'door_number', 'type', 'square_meters', 'is_active'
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
        $sql = "SELECT o.*, u.full_name, u.email, u.phone
                FROM occupancy o
                JOIN users u ON o.user_id = u.id
                WHERE o.apartment_id = ? AND o.is_current = 1";
        
        return self::rawQuery($sql, [$this->id]);
    }
    
    /**
     * Daire ile ilgili talepler
     */
    public function getTickets(int $limit = 10): array {
        $sql = "SELECT t.*, c.name as category_name, u.full_name as requester_name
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
        $blockName = $block ? $block['block_name'] : '';
        return "{$blockName} - Kat {$this->floor_number} / Daire {$this->door_number}";
    }
    
    /**
     * Blok ID'ye göre daireleri getir
     */
    public static function getByBlock(int $blockId): array {
        $sql = "SELECT * FROM apartments 
                WHERE block_id = ? AND is_active = 1
                ORDER BY floor_number, door_number";
        return self::rawQuery($sql, [$blockId]);
    }
    
    /**
     * Tüm daireleri blok bilgisiyle getir
     */
    public static function getAllWithBlock(): array {
        $sql = "SELECT a.*, b.block_name
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                WHERE a.is_active = 1
                ORDER BY b.block_name, a.floor_number, a.door_number";
        return self::rawQuery($sql, []);
    }
    
    /**
     * Talep yoğunluğuna göre daire sıralaması
     */
    public static function getByTicketCount(): array {
        $sql = "SELECT a.*, b.block_name, COUNT(t.id) as ticket_count
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                LEFT JOIN tickets t ON a.id = t.apartment_id
                WHERE a.is_active = 1
                GROUP BY a.id
                ORDER BY ticket_count DESC
                LIMIT 20";
        
        return self::rawQuery($sql, []);
    }
}
