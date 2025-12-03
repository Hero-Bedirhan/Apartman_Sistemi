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
        
        if (!Auth::isStaff() && !Auth::isAdmin()) {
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
        
        // Bildirimler
        $notifications = $user->getNotifications(10);
        $unreadCount = $user->getUnreadNotificationCount();
        
        $this->data['assignedTickets'] = $assignedTickets;
        $this->data['stats'] = $stats;
        $this->data['notifications'] = $notifications;
        $this->data['unreadCount'] = $unreadCount;
        
        $this->view('staff.dashboard', $this->data);
    }
    
    /**
     * Atanan talepler listesi
     */
    public function myTickets(): void {
        $status = $this->input('status');
        
        $filters = ['assigned_to' => Auth::id()];
        if ($status) {
            $filters['status'] = $status;
        }
        
        $tickets = Ticket::getFiltered($filters, 50);
        
        $this->data['tickets'] = $tickets;
        $this->data['selectedStatus'] = $status;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('staff.tickets.index', $this->data);
    }
    
    /**
     * Talep detayı
     */
    public function ticketDetail(int $id): void {
        $ticket = Ticket::getWithDetails($id);
        
        if (!$ticket) {
            $this->redirectWith('/staff/tickets', 'error', 'Talep bulunamadı.');
        }
        
        // Sadece kendi atanan taleplerini görebilir (admin hariç)
        if (!Auth::isAdmin() && $ticket['assigned_to'] != Auth::id()) {
            $this->redirectWith('/staff/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        $ticketObj = Ticket::find($id);
        $actions = $ticketObj->getActions();
        $attachments = $ticketObj->getAttachments();
        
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
        if (!$this->validateCSRFToken()) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Geçersiz istek.');
        }
        
        $ticket = Ticket::findOrFail($id);
        
        // Yetki kontrolü
        if (!Auth::isAdmin() && $ticket->assigned_to != Auth::id()) {
            $this->redirectWith('/staff/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        $newStatus = $this->input('status');
        $note = trim($this->input('note'));
        
        if ($ticket->changeStatus($newStatus, Auth::id(), $note)) {
            // Talep sahibine bildirim gönder
            if ($newStatus === Ticket::STATUS_RESOLVED) {
                Notification::createNotification(
                    $ticket->user_id,
                    'ticket_resolved',
                    'Talebiniz Çözüldü',
                    "'{$ticket->title}' talebiniz çözüldü. Lütfen onaylayınız.",
                    ['ticket_id' => $ticket->id]
                );
            }
            
            $this->redirectWith("/staff/tickets/{$id}", 'success', 'Durum başarıyla güncellendi.');
        } else {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Güncelleme sırasında bir hata oluştu.');
        }
    }
    
    /**
     * Talebe yorum ekle
     */
    public function addComment(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Geçersiz istek.');
        }
        
        $ticket = Ticket::findOrFail($id);
        
        // Yetki kontrolü
        if (!Auth::isAdmin() && $ticket->assigned_to != Auth::id()) {
            $this->redirectWith('/staff/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        $comment = trim($this->input('comment'));
        $isInternal = $this->input('is_internal', 0);
        
        if (empty($comment)) {
            $this->redirectWith("/staff/tickets/{$id}", 'error', 'Yorum boş olamaz.');
        }
        
        $ticket->addAction(Auth::id(), 'comment', null, null, $comment, $isInternal);
        
        // Dahili değilse talep sahibine bildirim
        if (!$isInternal) {
            Notification::createNotification(
                $ticket->user_id,
                'ticket_comment',
                'Talebinize Yorum Eklendi',
                "'{$ticket->title}' talebinize yeni bir yorum eklendi.",
                ['ticket_id' => $ticket->id]
            );
        }
        
        $this->redirectWith("/staff/tickets/{$id}", 'success', 'Yorum başarıyla eklendi.');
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
        
        if ($ticket->changeStatus(Ticket::STATUS_RESOLVED, Auth::id(), $note)) {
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
        $sql = "SELECT DATE(closed_at) as date, COUNT(*) as count
                FROM tickets 
                WHERE assigned_to = ? AND closed_at IS NOT NULL
                  AND closed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(closed_at)
                ORDER BY date ASC";
        
        $dailyStats = Ticket::rawQuery($sql, [$user->id]);
        
        $this->data['stats'] = $stats;
        $this->data['dailyStats'] = $dailyStats;
        
        $this->view('staff.stats', $this->data);
    }
}
