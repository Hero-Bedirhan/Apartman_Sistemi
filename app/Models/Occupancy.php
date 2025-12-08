<?php
/**
 * Occupancy Model
 * Oturum/İkamet bilgileri
 */

require_once __DIR__ . '/Model.php';

class Occupancy extends Model {
    protected static string $table = 'occupancies';
    
    protected array $fillable = [
        'user_id', 'apartment_id', 'is_owner', 'start_date', 'end_date', 'notes'
    ];
    
    // No type field in schema - using is_owner boolean instead
    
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
        $sql = "SELECT a.*, b.name as block_name 
                FROM apartments a
                JOIN blocks b ON a.block_id = b.id
                WHERE a.id = ?";
        return self::rawQuerySingle($sql, [$this->apartment_id]);
    }
    
    /**
     * Tip adını Türkçe getir
     */
    public function getTypeName(): string {
        return $this->is_owner ? 'Ev Sahibi' : 'Kiracı';
    }
    
    /**
     * Mevcut oturumları getir
     */
    public static function getCurrentOccupancies(): array {
        $sql = "SELECT o.*, u.name, u.email, u.phone,
                       a.apartment_number, a.floor, b.name as block_name
                FROM occupancies o
                JOIN users u ON o.user_id = u.id
                JOIN apartments a ON o.apartment_id = a.id
                JOIN blocks b ON a.block_id = b.id
                WHERE o.end_date IS NULL
                ORDER BY b.name, a.floor, a.apartment_number";
        
        return self::rawQuery($sql, []);
    }
    
    /**
     * Daire bazlı oturum bilgisi
     */
    public static function getByApartment(int $apartmentId): array {
        $sql = "SELECT o.*, u.name, u.email, u.phone
                FROM occupancies o
                JOIN users u ON o.user_id = u.id
                WHERE o.apartment_id = ?
                ORDER BY o.start_date DESC";
        
        return self::rawQuery($sql, [$apartmentId]);
    }
    
    /**
     * Kullanıcının aktif oturumu
     */
    public static function getCurrentByUser(int $userId): ?array {
        $sql = "SELECT o.*, a.apartment_number, a.floor, a.type as apartment_type,
                       b.name as block_name, b.id as block_id
                FROM occupancies o
                JOIN apartments a ON o.apartment_id = a.id
                JOIN blocks b ON a.block_id = b.id
                WHERE o.user_id = ? AND o.end_date IS NULL
                LIMIT 1";
        
        return self::rawQuerySingle($sql, [$userId]);
    }
}
