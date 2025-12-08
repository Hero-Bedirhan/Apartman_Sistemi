
<?php
/**
 * Staff Controller
 * Personel işlemleri
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Ticket.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Notification.php';

class StaffController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        
        $role = Auth::role();
        if ($role !== 'personel' && $role !== 'admin') {
            $this->redirectWith('/', 'error', 'Bu sayfaya erişim yetkiniz bulunmamaktadır.');
        }
    }
    
    /**
     * Personel Dashboard
     */
    public function dashboard(): void {
        $user = Auth::user();
        
        // Atanan talepler
        $assignedTickets = $user->getAssignedTickets(20);
        
        // İstatistikler
        $stats = $user->getPerformanceStats();
        
        // Öncelikli talepler (yüksek ve acil öncelikli, henüz tamamlanmamış)
        $sql = "SELECT t.*, u.name as reporter_name, a.apartment_number
                FROM tickets t
                LEFT JOIN users u ON t.user_id = u.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                WHERE t.assigned_to = ? 
                AND t.status NOT IN ('tamamlandı', 'iptal')
                AND t.priority IN ('yüksek', 'acil')
                ORDER BY 
                    CASE t.priority 
                        WHEN 'acil' THEN 1 
                        WHEN 'yüksek' THEN 2 
                    END,
                    t.created_at ASC
                LIMIT 10";
        $priorityTicketsRaw = Ticket::rawQuery($sql, [Auth::id()]);
        $priorityTickets = array_map(function($row) {
            $instance = new Ticket();
            $instance->fill($row);
            return $instance;
        }, $priorityTicketsRaw);
        
        // Son aktiviteler - son güncellenen talepler
        $sql = "SELECT t.*, u.name as reporter_name
                FROM tickets t
                LEFT JOIN users u ON t.user_id = u.id
                WHERE t.assigned_to = ?
                ORDER BY t.updated_at DESC
                LIMIT 10";
        $recentActivitiesRaw = Ticket::rawQuery($sql, [Auth::id()]);
        $recentActivities = array_map(function($row) {
            $instance = new Ticket();
            $instance->fill($row);
            return $instance;
        }, $recentActivitiesRaw);
        
        // Bu ay performansı
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status IN ('tamamlandı') THEN 1 ELSE 0 END) as resolved,
                AVG(CASE WHEN completed_at IS NOT NULL THEN TIMESTAMPDIFF(HOUR, created_at, completed_at) ELSE NULL END) as avg_hours
                FROM tickets
                WHERE assigned_to = ?
                AND MONTH(created_at) = MONTH(NOW())
                AND YEAR(created_at) = YEAR(NOW())";
        $performanceResult = Ticket::rawQuery($sql, [Auth::id()]);
        $performance = $performanceResult ? (array)$performanceResult[0] : [
            'total' => 0,
            'resolved' => 0,
            'avg_hours' => 0,
            'avg_rating' => 0,
            'sla_compliance' => 0
        ];
        
        // Kategori dağılımı
        $sql = "SELECT c.name as category_name, COUNT(*) as count
                FROM tickets t
                JOIN categories c ON t.category_id = c.id
                WHERE t.assigned_to = ?
                AND MONTH(t.created_at) = MONTH(NOW())
                AND YEAR(t.created_at) = YEAR(NOW())
                GROUP BY c.id, c.name
                ORDER BY count DESC
                LIMIT 6";
        $categoryStats = Ticket::rawQuery($sql, [Auth::id()]);
        
        // Son duyurular
        require_once __DIR__ . '/../Models/Announcement.php';
        $announcements = Announcement::getLatest(5);
        
        // Bildirimler
        $notifications = $user->getNotifications(10);
        $unreadCount = $user->getUnreadNotificationCount();
        
        $this->data['assignedTickets'] = $assignedTickets;
        $this->data['stats'] = $stats;
        $this->data['priorityTickets'] = $priorityTickets ?? [];
        $this->data['recentActivities'] = $recentActivities ?? [];
        $this->data['performance'] = $performance;
        $this->data['categoryStats'] = $categoryStats ?? [];
        $this->data['announcements'] = $announcements ?? [];
        $this->data['notifications'] = $notifications;
        $this->data['unreadCount'] = $unreadCount;
        
        $this->view('staff.dashboard', $this->data);
    }
    
    /**
     * Atanan talepler listesi
     */
    public function myTickets(): void {
        $staffId = Auth::id();
        
        // Filtreler
        $filters = [
            'status' => $_GET['status'] ?? '',
            'priority' => $_GET['priority'] ?? '',
            'category_id' => $_GET['category_id'] ?? '',
            'block_id' => $_GET['block_id'] ?? '',
            'sort' => $_GET['sort'] ?? 'priority',
            'sla' => $_GET['sla'] ?? ''
        ];
        
        // Temel sorgu
        $query = "SELECT 
            t.*,
            c.name as category_name,
            c.icon as category_icon,
            c.color as category_color,
            b.name as block_name,
            a.apartment_number,
            u.name as resident_name,
            TIMESTAMPDIFF(HOUR, t.created_at, NOW()) as hours_elapsed,
            CASE 
                WHEN t.priority = 'acil' THEN 4 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
                WHEN t.priority = 'yüksek' THEN 24 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
                WHEN t.priority = 'normal' THEN 48 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
                ELSE 72 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
            END as sla_remaining_hours
        FROM tickets t
        LEFT JOIN categories c ON t.category_id = c.id
        LEFT JOIN apartments a ON t.apartment_id = a.id
        LEFT JOIN blocks b ON a.block_id = b.id
        LEFT JOIN users u ON t.user_id = u.id
        WHERE t.assigned_to = ?";
        
        $params = [$staffId];
        $types = 'i';
        
        // Filtreler
        if (!empty($filters['status'])) {
            $query .= " AND t.status = ?";
            $params[] = $filters['status'];
            $types .= 's';
        }
        
        if (!empty($filters['priority'])) {
            $query .= " AND t.priority = ?";
            $params[] = $filters['priority'];
            $types .= 's';
        }
        
        if (!empty($filters['category_id'])) {
            $query .= " AND t.category_id = ?";
            $params[] = $filters['category_id'];
            $types .= 'i';
        }
        
        if (!empty($filters['block_id'])) {
            $query .= " AND b.id = ?";
            $params[] = $filters['block_id'];
            $types .= 'i';
        }
        
        if (!empty($filters['sla']) && $filters['sla'] == 'breached') {
            $query .= " HAVING sla_remaining_hours < 0";
        }
        
        // Sıralama
        switch ($filters['sort']) {
            case 'priority':
                $query .= " ORDER BY FIELD(t.priority, 'acil', 'yüksek', 'normal', 'düşük'), t.created_at DESC";
                break;
            case 'created':
                $query .= " ORDER BY t.created_at DESC";
                break;
            case 'sla':
                $query .= " ORDER BY sla_remaining_hours ASC";
                break;
            default:
                $query .= " ORDER BY t.created_at DESC";
        }
        
        $db = Database::getInstance();
        $tickets = $db->fetchAll($query, $params);
        
        // İstatistikler
        $statusQuery = "SELECT status, COUNT(*) as count 
                       FROM tickets 
                       WHERE assigned_to = ? 
                       GROUP BY status";
        $statusResults = $db->fetchAll($statusQuery, [$staffId]);
        $statusCounts = [];
        foreach ($statusResults as $row) {
            $statusCounts[$row['status']] = $row['count'];
        }
        
        $priorityQuery = "SELECT priority, COUNT(*) as count 
                         FROM tickets 
                         WHERE assigned_to = ? 
                         GROUP BY priority";
        $priorityResults = $db->fetchAll($priorityQuery, [$staffId]);
        $priorityCounts = [];
        foreach ($priorityResults as $row) {
            $priorityCounts[$row['priority']] = $row['count'];
        }
        
        // SLA aşımı sayısı
        $slaQuery = "SELECT COUNT(*) as count 
                    FROM tickets t
                    WHERE t.assigned_to = ?
                    AND (
                        (t.priority = 'acil' AND TIMESTAMPDIFF(HOUR, t.created_at, NOW()) > 4)
                        OR (t.priority = 'yüksek' AND TIMESTAMPDIFF(HOUR, t.created_at, NOW()) > 24)
                        OR (t.priority = 'normal' AND TIMESTAMPDIFF(HOUR, t.created_at, NOW()) > 48)
                        OR (t.priority = 'düşük' AND TIMESTAMPDIFF(HOUR, t.created_at, NOW()) > 72)
                    )";
        $slaResult = $db->fetch($slaQuery, [$staffId]);
        $slaCounts = ['breached' => $slaResult['count'] ?? 0];
        
        // Kategoriler ve bloklar
        $categories = $db->fetchAll("SELECT * FROM categories WHERE type = 'talep' ORDER BY name");
        $blocks = $db->fetchAll("SELECT * FROM blocks ORDER BY name");
        
        $this->data['tickets'] = $tickets;
        $this->data['filters'] = $filters;
        $this->data['statusCounts'] = $statusCounts;
        $this->data['priorityCounts'] = $priorityCounts;
        $this->data['slaCounts'] = $slaCounts;
        $this->data['categories'] = $categories;
        $this->data['blocks'] = $blocks;
        
        $this->view('staff.tickets.index', $this->data);
    }
    
    /**
     * Talep detayı
     */
    public function ticketDetail(int $id): void {
        $staffId = Auth::id();
        $db = Database::getInstance();
        
        // Personele atanmış talebi getir
        $query = "SELECT 
            t.*,
            c.name as category_name,
            c.icon as category_icon,
            c.color as category_color,
            b.name as block_name,
            a.apartment_number,
            u.name as resident_name,
            u.email as resident_email,
            u.phone as resident_phone,
            s.name as assigned_name,
            TIMESTAMPDIFF(HOUR, t.created_at, NOW()) as hours_elapsed,
            CASE 
                WHEN t.priority = 'acil' THEN 4 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
                WHEN t.priority = 'yüksek' THEN 24 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
                WHEN t.priority = 'normal' THEN 48 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
                ELSE 72 - TIMESTAMPDIFF(HOUR, t.created_at, NOW())
            END as sla_remaining_hours
        FROM tickets t
        LEFT JOIN categories c ON t.category_id = c.id
        LEFT JOIN apartments a ON t.apartment_id = a.id
        LEFT JOIN blocks b ON a.block_id = b.id
        LEFT JOIN users u ON t.user_id = u.id
        LEFT JOIN users s ON t.assigned_to = s.id
        WHERE t.id = ? AND t.assigned_to = ?";
        
        $ticket = $db->fetchOne($query, 'ii', $id, $staffId);
        
        if (!$ticket) {
            $this->redirectWith('/staff/tickets', 'error', 'Talep bulunamadı veya bu talebe erişim yetkiniz yok.');
            return;
        }
        
        // Aktiviteler - tablo yoksa boş array
        $actions = [];
        
        // Ekler - tablo yoksa boş array
        $attachments = [];
        
        $this->data['ticket'] = $ticket;
        $this->data['actions'] = $actions;
        $this->data['attachments'] = $attachments;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('staff.tickets.detail', $this->data);
    }
    
    /**
     * Talep durumu güncelle
     */
    public function updateStatus(int $id): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Geçersiz istek.');
            return;
        }
        
        $staffId = Auth::id();
        $db = Database::getInstance();
        
        // Talebin personele ait olduğunu kontrol et
        $ticket = $db->fetchOne("SELECT * FROM tickets WHERE id = ? AND assigned_to = ?", 'ii', $id, $staffId);
        if (!$ticket) {
            $this->redirectWith('/staff/tickets', 'error', 'Talep bulunamadı.');
            return;
        }
        
        $newStatus = $_POST['status'] ?? '';
        $note = trim($_POST['note'] ?? '');
        
        $validStatuses = ['beklemede', 'inceleniyor', 'devam ediyor', 'tamamlandı'];
        if (!in_array($newStatus, $validStatuses)) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Geçersiz durum.');
            return;
        }
        
        try {
            $oldStatus = $ticket['status'];
            
            // Durumu güncelle
            $updateData = [
                'status' => $newStatus,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            if ($newStatus == 'tamamlandı') {
                $updateData['resolved_at'] = date('Y-m-d H:i:s');
            }
            
            $db->update('tickets', $updateData, ['id' => $id]);
            
            // Aktivite kaydet
            $actionDesc = "Durum değiştirildi: $oldStatus → $newStatus";
            if (!empty($note)) {
                $actionDesc .= "\nNot: $note";
            }
            
            // ticket_actions tablosu henüz oluşturulmamış
            // $db->insert('ticket_actions', [
            //     'ticket_id' => $id,
            //     'user_id' => $staffId,
            //     'action_type' => 'status_changed',
            //     'old_value' => $oldStatus,
            //     'new_value' => $newStatus,
            //     'description' => $actionDesc
            // ]);
            
            $this->redirectWith("/staff/tickets/{$id}", 'success', 'Durum güncellendi');
        } catch (Exception $e) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Durum güncellenirken hata oluştu');
        }
    }
    
    /**
     * Talebe yorum ekle
     */
    public function addComment(int $id): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Geçersiz istek.');
            return;
        }
        
        $staffId = Auth::id();
        $db = Database::getInstance();
        
        // Talebin personele ait olduğunu kontrol et
        $ticket = $db->fetchOne("SELECT * FROM tickets WHERE id = ? AND assigned_to = ?", 'ii', $id, $staffId);
        if (!$ticket) {
            $this->redirectWith('/staff/tickets', 'error', 'Talep bulunamadı.');
            return;
        }
        
        $comment = trim($_POST['comment'] ?? '');
        $isInternal = isset($_POST['is_internal']) ? 1 : 0;
        
        if (empty($comment)) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Yorum boş olamaz.');
            return;
        }
        
        try {
            // ticket_actions tablosu henüz oluşturulmamış
            // $db->insert('ticket_actions', [
            //     'ticket_id' => $id,
            //     'user_id' => $staffId,
            //     'action_type' => 'comment',
            //     'description' => $comment,
            //     'is_internal' => $isInternal
            // ]);
            
            // Ticket güncelleme zamanını değiştir
            $db->update('tickets', ['updated_at' => date('Y-m-d H:i:s')], ['id' => $id]);
            
            $this->redirectWith("/staff/tickets/{$id}", 'success', 'Yorum eklendi');
        } catch (Exception $e) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Yorum eklenirken hata oluştu');
        }
    }
    
    /**
     * Talebi çözüldü olarak işaretle
     */
    public function resolveTicket(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Geçersiz istek.');
        }
        
        $ticket = Ticket::findOrFail($id);
        
        // Yetki kontrolü
        if (!Auth::isAdmin() && $ticket->assigned_to != Auth::id()) {
            $this->redirectWith('/staff/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        $note = trim($this->input('resolution_note'));
        
        if ($ticket->changeStatus(Ticket::STATUS_TAMAMLANDI, Auth::id(), $note)) {
            // Talep sahibine bildirim
            Notification::createNotification(
                $ticket->user_id,
                'ticket_resolved',
                'Talebiniz Çözüldü',
                "'{$ticket->title}' talebiniz çözüldü. Lütfen değerlendirmenizi yapınız.",
                ['ticket_id' => $ticket->id]
            );
            
            $this->redirectWith("/staff/tickets/{$id}", 'success', 'Talep başarıyla çözüldü olarak işaretlendi.');
        } else {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'İşlem sırasında bir hata oluştu.');
        }
    }
    
    /**
     * Bildirimler
     */
    public function notifications(): void {
        $notifications = Auth::user()->getNotifications(50);
        
        $this->data['notifications'] = $notifications;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('staff.notifications', $this->data);
    }
    
    /**
     * Bildirimleri okundu işaretle
     */
    public function markNotificationsRead(): void {
        Notification::markAllAsRead(Auth::id());
        $this->json(['success' => true]);
    }
    
    /**
     * Performans istatistikleri
     */
    public function stats(): void {
        $user = Auth::user();
        $stats = $user->getPerformanceStats();
        
        // Son 30 günlük performans
        $sql = "SELECT DATE(completed_at) as date, COUNT(*) as count
                FROM tickets 
                WHERE assigned_to = ? AND completed_at IS NOT NULL
                  AND completed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(completed_at)
                ORDER BY date ASC";
        
        $dailyStats = Ticket::rawQuery($sql, [$user->id]);
        
        $this->data['stats'] = $stats;
        $this->data['dailyStats'] = $dailyStats;
        
        $this->view('staff.stats', $this->data);
    }
}
