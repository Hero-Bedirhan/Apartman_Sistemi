<?php
/**
 * Notification Model
 * Bildirim işlemleri
 */

require_once __DIR__ . '/Model.php';

class Notification extends Model {
    protected static string $table = 'notifications';
    
    protected array $fillable = [
        'user_id', 'type', 'title', 'message', 'data', 'is_read', 'read_at'
    ];
    
    /**
     * Bildirimi okundu olarak işaretle
     */
    public function markAsRead(): bool {
        $this->is_read = 1;
        $this->read_at = date('Y-m-d H:i:s');
        return $this->save();
    }
    
    /**
     * Kullanıcının bildirimlerini getir
     */
    public static function getByUser(int $userId, int $limit = 20): array {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = ? 
                ORDER BY created_at DESC 
                LIMIT ?";
        
        return self::rawQuery($sql, [$userId, $limit]);
    }
    
    /**
     * Kullanıcının okunmamış bildirimlerini getir
     */
    public static function getUnreadByUser(int $userId): array {
        $sql = "SELECT * FROM notifications 
                WHERE user_id = ? AND is_read = 0
                ORDER BY created_at DESC";
        
        return self::rawQuery($sql, [$userId]);
    }
    
    /**
     * Tümünü okundu olarak işaretle
     */
    public static function markAllAsRead(int $userId): int {
        $db = Database::getInstance();
        return $db->update('notifications', 
            ['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')],
            'user_id = ? AND is_read = 0',
            [$userId]
        );
    }
    
    /**
     * Yeni bildirim oluştur
     */
    public static function createNotification(int $userId, string $type, string $title, string $message, ?array $data = null): int {
        $db = Database::getInstance();
        return $db->insert('notifications', [
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data ? json_encode($data) : null
        ]);
    }
}
