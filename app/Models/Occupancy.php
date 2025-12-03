<?php
/**
 * Occupancy Model
 * Oturum/İkamet bilgileri
 */

require_once __DIR__ . '/Model.php';

class Occupancy extends Model {
    protected static string $table = 'occupancy';
    
    protected array $fillable = [
        'user_id', 'apartment_id', 'type', 'start_date', 'end_date', 'is_current', 'notes'
    ];
    
    // Tip sabitleri
    const TYPE_OWNER = 'owner';
    const TYPE_TENANT = 'tenant';
    
    /**
     * Kullanıcı bilgisi
     */
    public function getUser(): ?array {
        $sql = "SELECT * FROM users WHERE id = ?";
        return self::rawQuerySingle($sql, [$this->user_id]);
    }
    
    /**
     * Daire bilgisi
     */
    public function getApartment(): ?array {
        $sql = "SELECT a.*, b.block_name 
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                WHERE a.id = ?";
        return self::rawQuerySingle($sql, [$this->apartment_id]);
    }
    
    /**
     * Tip adını Türkçe getir
     */
    public function getTypeName(): string {
        return $this->type === self::TYPE_OWNER ? 'Ev Sahibi' : 'Kiracı';
    }
    
    /**
     * Mevcut oturumları getir
     */
    public static function getCurrentOccupancies(): array {
        $sql = "SELECT o.*, u.full_name, u.email, u.phone,
                       a.door_number, a.floor_number, b.block_name
                FROM occupancy o
                JOIN users u ON o.user_id = u.id
                JOIN apartments a ON o.apartment_id = a.id
                JOIN blocks b ON a.block_id = b.id
                WHERE o.is_current = 1
                ORDER BY b.block_name, a.floor_number, a.door_number";
        
        return self::rawQuery($sql, []);
    }
    
    /**
     * Daire bazlı oturum bilgisi
     */
    public static function getByApartment(int $apartmentId): array {
        $sql = "SELECT o.*, u.full_name, u.email, u.phone
                FROM occupancy o
                JOIN users u ON o.user_id = u.id
                WHERE o.apartment_id = ?
                ORDER BY o.start_date DESC";
        
        return self::rawQuery($sql, [$apartmentId]);
    }
    
    /**
     * Kullanıcının aktif oturumu
     */
    public static function getCurrentByUser(int $userId): ?array {
        $sql = "SELECT o.*, a.door_number, a.floor_number, a.type as apartment_type,
                       b.block_name, b.id as block_id
                FROM occupancy o
                JOIN apartments a ON o.apartment_id = a.id
                JOIN blocks b ON a.block_id = b.id
                WHERE o.user_id = ? AND o.is_current = 1
                LIMIT 1";
        
        return self::rawQuerySingle($sql, [$userId]);
    }
}
