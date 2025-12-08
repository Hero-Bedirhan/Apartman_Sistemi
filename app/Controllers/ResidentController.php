<?php
/**
 * Resident Controller
 * Site Sakini işlemleri
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Ticket.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Occupancy.php';
require_once __DIR__ . '/../Models/Announcement.php';
require_once __DIR__ . '/../Models/Notification.php';
require_once __DIR__ . '/../Database.php';

class ResidentController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAuth();
        
        if (!Auth::isResident() && !Auth::isAdmin()) {
            $this->redirectWith('/', 'error', 'Bu sayfaya erişim yetkiniz bulunmamaktadır.');
        }
    }
    
    /**
     * Sakin Dashboard
     */
    public function dashboard(): void {
        $user = Auth::user();
        
        // Kullanıcı oturumu kontrolü
        if (!$user) {
            $this->redirectWith('/auth/login', 'error', 'Oturumunuz sonlanmış. Lütfen tekrar giriş yapın.');
            return;
        }
        
        $occupancy = Occupancy::getCurrentByUser($user->id);
        
        // Occupancy bilgilerini user objesine ekle
        if ($occupancy) {
            $user->block_name = $occupancy['block_name'];
            $user->apartment_number = $occupancy['apartment_number'] ?? null;
        }
        
        // Kendi talepleri
        $myTickets = $user->getTickets(10);
        
        // Ortak alan talepleri (is_public alanı olmadığı için tüm talepleri göster)
        $publicTickets = [];
        
        // Duyurular
        $blockId = $occupancy ? $occupancy['block_id'] : null;
        $announcements = Announcement::getActiveAnnouncements($blockId);
        
        // Bildirimler
        $notifications = $user->getNotifications(5);
        $unreadCount = $user->getUnreadNotificationCount();
        
        // İstatistikler
        $stats = [
            'total' => count($user->getTickets(100)),
            'open' => 0,
            'resolved' => 0
        ];
        
        foreach ($user->getTickets(100) as $t) {
            if (in_array($t['status'], ['beklemede', 'inceleniyor', 'devam ediyor'])) {
                $stats['open']++;
            } elseif ($t['status'] === 'tamamlandı') {
                $stats['resolved']++;
            }
        }
        
        $this->data['user'] = $user;
        $this->data['occupancy'] = $occupancy;
        $this->data['myTickets'] = $myTickets;
        $this->data['publicTickets'] = $publicTickets;
        $this->data['announcements'] = $announcements;
        $this->data['notifications'] = $notifications;
        $this->data['unreadCount'] = $unreadCount;
        $this->data['stats'] = $stats;
        
        $this->view('resident.dashboard', $this->data);
    }
    
    /**
     * Talep listesi
     */
    public function myTickets(): void {
        $status = $this->input('status');
        $search = $this->input('search');
        $category_id = $this->input('category_id');
        
        $filters = ['user_id' => Auth::id()];
        if ($status) {
            $filters['status'] = $status;
        }
        if ($category_id) {
            $filters['category_id'] = $category_id;
        }
        if ($search) {
            $filters['search'] = $search;
        }
        
        $tickets = Ticket::getFiltered($filters, 50);
        $categories = Category::getActiveCategories();
        
        $this->data['tickets'] = $tickets;
        $this->data['categories'] = $categories;
        $this->data['filters'] = [
            'status' => $status,
            'category_id' => $category_id,
            'search' => $search
        ];
        
        $this->view('resident.tickets.index', $this->data);
    }
    
    /**
     * Yeni talep formu
     */
    public function createTicket(): void {
        $occupancy = Occupancy::getCurrentByUser(Auth::id());
        $categories = Category::getActiveCategories();
        
        $this->data['occupancy'] = $occupancy;
        $this->data['categories'] = $categories;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('resident.tickets.create', $this->data);
    }
    
    /**
     * Talep kaydet
     */
    public function storeTicket(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/resident/tickets/create', 'error', 'Geçersiz istek.');
        }
        
        $occupancy = Occupancy::getCurrentByUser(Auth::id());
        $category = Category::find($this->input('category_id'));
        
        // Öncelik değerini al ve doğrula
        $validPriorities = ['düşük', 'normal', 'yüksek', 'acil'];
        $priority = $this->input('priority', $category ? $category->default_priority : 'normal');
        if (!in_array($priority, $validPriorities)) {
            $priority = 'normal';
        }
        
        // Talep oluştur
        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'apartment_id' => $occupancy ? $occupancy['apartment_id'] : null,
            'category_id' => $this->input('category_id'),
            'title' => trim($this->input('title')),
            'description' => trim($this->input('description')),
            'priority' => $priority,
            'status' => Ticket::STATUS_BEKLEMEDE
        ]);
        
        // İlk aksiyonu ekle
        $ticket->addAction(Auth::id(), 'created', null, 'new', 'Talep oluşturuldu');
        
        // Otomatik atama kontrolü
        if ($category && $category->auto_assign_to) {
            $ticket->assignTo($category->auto_assign_to, Auth::id(), 'Otomatik atama (kategori bazlı)');
        }
        
        // Dosya yükleme
        $file = $this->file('attachment');
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $filename = $this->uploadFile(
                $file,
                __DIR__ . '/../../public/uploads/tickets',
                ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']
            );
            
            if ($filename) {
                $db = Database::getInstance();
                $db->insert('ticket_attachments', [
                    'ticket_id' => $ticket->id,
                    'user_id' => Auth::id(),
                    'file_name' => $file['name'],
                    'file_path' => 'uploads/tickets/' . $filename,
                    'file_type' => $file['type'],
                    'file_size' => $file['size']
                ]);
                
                $ticket->addAction(Auth::id(), 'attachment_added', null, null, 'Dosya eklendi: ' . $file['name']);
            }
        }
        
        // Adminlere bildirim
        $admins = User::where('role', User::ROLE_ADMIN);
        foreach ($admins as $admin) {
            Notification::createNotification(
                $admin->id,
                'new_ticket',
                'Yeni Talep',
                "Yeni bir talep oluşturuldu: {$ticket->title}",
                "/admin/tickets/{$ticket->id}"
            );
        }
        
        $this->redirectWith('/resident/tickets', 'success', 'Talebiniz başarıyla gönderildi! En kısa sürede yanıt verilecektir.');
    }
    
    /**
     * Talep detayı
     */
    public function ticketDetail(int $id): void {
        $ticket = Ticket::getWithDetails($id);
        
        if (!$ticket) {
            $this->redirectWith('/resident/tickets', 'error', 'Talep bulunamadı.');
        }
        
        // Sadece kendi taleplerini görebilir
        if ($ticket['user_id'] != Auth::id()) {
            $this->redirectWith('/resident/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        $ticketObj = Ticket::find($id);
        $actions = $ticketObj->getActions();
        $attachments = $ticketObj->getAttachments();
        
        // Dahili yorumları filtrele (sakin göremez)
        $actions = array_filter($actions, function($action) use ($ticket) {
            // Kendi talebi değilse dahili yorumları gösterme
            if ($ticket['user_id'] != Auth::id() && $action['is_internal']) {
                return false;
            }
            return true;
        });
        
        $this->data['ticket'] = $ticket;
        $this->data['actions'] = array_values($actions);
        $this->data['attachments'] = $attachments;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        $this->data['canRate'] = false; // Rating functionality not implemented in current schema
        
        $this->view('resident.tickets.detail', $this->data);
    }
    
    /**
     * Talebi onayla ve puanla
     */
    public function rateTicket(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith("/resident/tickets/{$id}", 'error', 'Geçersiz istek.');
        }
        
        $ticket = Ticket::findOrFail($id);
        
        // Sadece kendi talebi
        if ($ticket->user_id != Auth::id()) {
            $this->redirectWith('/resident/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        // Sadece tamamlanmış talepler puanlanabilir
        if ($ticket->status !== Ticket::STATUS_TAMAMLANDI) {
            $this->redirectWith("/resident/tickets/{$id}", 'error', 'Sadece tamamlanmış talepler puanlanabilir.');
        }
        
        $score = (int) $this->input('score');
        $comment = trim($this->input('comment'));
        
        if ($score < 1 || $score > 5) {
            $this->redirectWith("/resident/tickets/{$id}", 'error', 'Puan 1-5 arasında olmalıdır.');
        }
        
        if ($ticket->rate($score, $comment)) {
            // Personele bildirim
            if ($ticket->assigned_to) {
                Notification::createNotification(
                    $ticket->assigned_to,
                    'ticket_rated',
                    'Talep Puanlandı',
                    "'{$ticket->title}' talebi {$score}/5 puan aldı.",
                    ['ticket_id' => $ticket->id]
                );
            }
            
            $this->redirectWith("/resident/tickets/{$id}", 'success', 'Değerlendirmeniz için teşekkür ederiz!');
        } else {
            $this->redirectWith("/resident/tickets/{$id}", 'error', 'Puanlama sırasında bir hata oluştu.');
        }
    }
    
    /**
     * Talebe yorum ekle
     */
    public function addComment(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith("/resident/tickets/{$id}", 'error', 'Geçersiz istek.');
        }
        
        $ticket = Ticket::findOrFail($id);
        
        // Sadece kendi talebine yorum yapabilir
        if ($ticket->user_id != Auth::id()) {
            $this->redirectWith('/resident/tickets', 'error', 'Bu talebe erişim yetkiniz yok.');
        }
        
        $comment = trim($this->input('comment'));
        
        if (empty($comment)) {
            $this->redirectWith("/resident/tickets/{$id}", 'error', 'Yorum boş olamaz.');
        }
        
        $ticket->addAction(Auth::id(), 'comment', null, null, $comment, false);
        
        // Atanan personele bildirim
        if ($ticket->assigned_to) {
            Notification::createNotification(
                $ticket->assigned_to,
                'ticket_comment',
                'Talebe Yorum Eklendi',
                "'{$ticket->title}' talebine sakin tarafından yorum eklendi.",
                ['ticket_id' => $ticket->id]
            );
        }
        
        $this->redirectWith("/resident/tickets/{$id}", 'success', 'Yorumunuz başarıyla eklendi.');
    }
    
    /**
     * Ortak alan talepleri
     */
    public function publicTickets(): void {
        // is_public alanı olmadığı için tüm talepleri göster
        $tickets = Ticket::getFiltered([], 50);
        
        $this->data['tickets'] = $tickets;
        
        $this->view('resident.tickets.public', $this->data);
    }
    
    /**
     * Duyurular
     */
    public function announcements(): void {
        $occupancy = Occupancy::getCurrentByUser(Auth::id());
        $blockId = $occupancy ? $occupancy['block_id'] : null;
        $announcements = Announcement::getActiveAnnouncements($blockId);
        
        $this->data['announcements'] = $announcements;
        
        $this->view('resident.announcements', $this->data);
    }
    
    /**
     * Bildirimler
     */
    public function notifications(): void {
        $notifications = Auth::user()->getNotifications(50);
        
        $this->data['notifications'] = $notifications;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('resident.notifications', $this->data);
    }
    
    /**
     * Bildirimleri okundu işaretle
     */
    public function markNotificationsRead(): void {
        Notification::markAllAsRead(Auth::id());
        $this->json(['success' => true]);
    }
}
