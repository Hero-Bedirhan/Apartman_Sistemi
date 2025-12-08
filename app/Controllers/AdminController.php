<?php
/**
 * Admin Controller
 * Yönetici işlemleri
 */

require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Block.php';
require_once __DIR__ . '/../Models/Apartment.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/../Models/Ticket.php';
require_once __DIR__ . '/../Models/Occupancy.php';
require_once __DIR__ . '/../Models/Announcement.php';
require_once __DIR__ . '/../Models/Notification.php';

class AdminController extends Controller {
    
    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
    }
    
    /**
     * Admin Dashboard
     */
    public function dashboard(): void {
        // Genel istatistikler
        $stats = Ticket::getDashboardStats() ?? [];
        $categoryStats = Category::getStatistics() ?? [];
        $blockHeatmap = Block::getTicketHeatmap() ?? [];
        $dailyStats = Ticket::getDailyStats(30) ?? [];
        $topCategories = Category::getTopCategories(5) ?? [];
        
        // Son talepler
        $recentTickets = Ticket::getFiltered([], 10) ?? [];
        
        // Acil talepler
        $urgentTickets = Ticket::getFiltered(['priority' => 'acil', 'status' => 'beklemede'], 5) ?? [];
        
        // Personel performansı
        $staffMembers = User::getActiveStaffMembers() ?? [];
        $staffPerformance = [];
        foreach ($staffMembers as $staff) {
            $staffPerformance[] = [
                'user' => $staff,
                'stats' => $staff->getPerformanceStats() ?? []
            ];
        }
        
        $this->data['stats'] = $stats;
        $this->data['categoryStats'] = $categoryStats;
        $this->data['blockHeatmap'] = $blockHeatmap;
        $this->data['dailyStats'] = $dailyStats;
        $this->data['topCategories'] = $topCategories;
        $this->data['recentTickets'] = $recentTickets;
        $this->data['urgentTickets'] = $urgentTickets;
        $this->data['staffPerformance'] = $staffPerformance;
        
        $this->view('admin.dashboard', $this->data);
    }
    
    // ==================== KULLANICI YÖNETİMİ ====================
    
    /**
     * Kullanıcı listesi
     */
    public function users(): void {
        $role = $this->input('role');
        $users = $role ? User::where('role', $role) : User::all('name');
        
        $this->data['users'] = $users;
        $this->data['selectedRole'] = $role;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.users.index', $this->data);
    }
    
    /**
     * Yeni kullanıcı formu
     */
    public function createUser(): void {
        $blocks = Block::getActiveBlocks();
        $apartments = Apartment::getAllWithBlock();
        
        $this->data['blocks'] = $blocks;
        $this->data['apartments'] = $apartments;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.users.create', $this->data);
    }
    
    /**
     * Kullanıcı kaydet
     */
    public function storeUser(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/users', 'error', 'Geçersiz istek.');
        }
        
        $email = trim($this->input('email'));
        
        // Email kontrolü
        if (User::findByEmail($email)) {
            $this->redirectWith('/admin/users/create', 'error', 'Bu e-posta adresi zaten kayıtlı.');
        }
        
        $user = User::create([
            'full_name' => trim($this->input('full_name')),
            'email' => $email,
            'password' => User::hashPassword($this->input('password')),
            'phone' => trim($this->input('phone')),
            'role' => $this->input('role'),
            'is_active' => $this->input('is_active', 1)
        ]);
        
        // Site sakini ise daire ataması
        if ($user->role === User::ROLE_RESIDENT && $this->input('apartment_id')) {
            Occupancy::create([
                'user_id' => $user->id,
                'apartment_id' => $this->input('apartment_id'),
                'type' => $this->input('occupancy_type', 'tenant'),
                'start_date' => $this->input('start_date', date('Y-m-d')),
                'is_current' => 1
            ]);
        }
        
        $this->redirectWith('/admin/users', 'success', 'Kullanıcı başarıyla oluşturuldu.');
    }
    
    /**
     * Kullanıcı düzenleme formu
     */
    public function editUser(int $id): void {
        $user = User::findOrFail($id);
        $occupancy = Occupancy::getCurrentByUser($id);
        $blocks = Block::getActiveBlocks();
        $apartments = Apartment::getAllWithBlock();
        
        $this->data['user'] = $user;
        $this->data['occupancy'] = $occupancy;
        $this->data['blocks'] = $blocks;
        $this->data['apartments'] = $apartments;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.users.edit', $this->data);
    }
    
    /**
     * Kullanıcı güncelle
     */
    public function updateUser(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/users', 'error', 'Geçersiz istek.');
        }
        
        $user = User::findOrFail($id);
        
        $user->full_name = trim($this->input('full_name'));
        $user->phone = trim($this->input('phone'));
        $user->role = $this->input('role');
        $user->is_active = $this->input('is_active', 0);
        
        // Şifre değişikliği
        if ($this->input('password')) {
            $user->password = User::hashPassword($this->input('password'));
        }
        
        $user->save();
        
        // Daire ataması güncelleme
        if ($user->role === User::ROLE_RESIDENT) {
            $apartmentId = $this->input('apartment_id');
            $currentOccupancy = Occupancy::getCurrentByUser($id);
            
            if ($apartmentId) {
                if ($currentOccupancy && $currentOccupancy['apartment_id'] != $apartmentId) {
                    // Mevcut oturumu kapat
                    $db = Database::getInstance();
                    $db->update('occupancy', ['is_current' => 0, 'end_date' => date('Y-m-d')], 
                        'user_id = ? AND is_current = 1', [$id]);
                    
                    // Yeni oturum oluştur
                    Occupancy::create([
                        'user_id' => $id,
                        'apartment_id' => $apartmentId,
                        'type' => $this->input('occupancy_type', 'tenant'),
                        'start_date' => date('Y-m-d'),
                        'is_current' => 1
                    ]);
                } elseif (!$currentOccupancy) {
                    Occupancy::create([
                        'user_id' => $id,
                        'apartment_id' => $apartmentId,
                        'type' => $this->input('occupancy_type', 'tenant'),
                        'start_date' => date('Y-m-d'),
                        'is_current' => 1
                    ]);
                }
            }
        }
        
        $this->redirectWith('/admin/users', 'success', 'Kullanıcı başarıyla güncellendi.');
    }
    
    /**
     * Kullanıcı sil
     */
    public function deleteUser(int $id): void {
        $user = User::findOrFail($id);
        
        // Kendini silemez
        if ($user->id === Auth::id()) {
            $this->redirectWith('/admin/users', 'error', 'Kendinizi silemezsiniz.');
        }
        
        $user->delete();
        $this->redirectWith('/admin/users', 'success', 'Kullanıcı başarıyla silindi.');
    }
    
    // ==================== BLOK YÖNETİMİ ====================
    
    /**
     * Blok listesi
     */
    public function blocks(): void {
        $blocks = Block::all('name');
        
        foreach ($blocks as $block) {
            $block->stats = $block->getStats();
        }
        
        $this->data['blocks'] = $blocks;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.blocks.index', $this->data);
    }
    
    /**
     * Blok kaydet
     */
    public function storeBlock(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/blocks', 'error', 'Geçersiz istek.');
        }
        
        Block::create([
            'block_name' => trim($this->input('block_name')),
            'total_floors' => $this->input('total_floors', 1),
            'description' => trim($this->input('description')),
            'is_active' => 1
        ]);
        
        $this->redirectWith('/admin/blocks', 'success', 'Blok başarıyla oluşturuldu.');
    }
    
    /**
     * Blok güncelle
     */
    public function updateBlock(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/blocks', 'error', 'Geçersiz istek.');
        }
        
        $block = Block::findOrFail($id);
        $block->block_name = trim($this->input('block_name'));
        $block->total_floors = $this->input('total_floors');
        $block->description = trim($this->input('description'));
        $block->is_active = $this->input('is_active', 0);
        $block->save();
        
        $this->redirectWith('/admin/blocks', 'success', 'Blok başarıyla güncellendi.');
    }
    
    // ==================== DAİRE YÖNETİMİ ====================
    
    /**
     * Daire listesi
     */
    public function apartments(): void {
        $blockId = $this->input('block_id');
        
        if ($blockId) {
            $apartments = Apartment::getByBlock($blockId) ?? [];
        } else {
            $apartments = Apartment::getAllWithBlock() ?? [];
        }
        
        $blocks = Block::getActiveBlocks() ?? [];
        
        $this->data['apartments'] = $apartments ?? [];
        $this->data['blocks'] = $blocks;
        $this->data['selectedBlock'] = $blockId;
        $this->data['filters'] = ['block_id' => $blockId];
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.apartments.index', $this->data);
    }
    
    /**
     * Daire kaydet
     */
    public function storeApartment(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/apartments', 'error', 'Geçersiz istek.');
        }
        
        Apartment::create([
            'block_id' => $this->input('block_id'),
            'floor' => $this->input('floor_number', 0),
            'apartment_number' => trim($this->input('apartment_number')),
            'type' => $this->input('room_count', '2+1'),
            'area' => $this->input('square_meters') ?: null,
            'status' => 'boş'
        ]);
        
        $this->redirectWith('/admin/apartments', 'success', 'Daire başarıyla oluşturuldu.');
    }
    
    /**
     * Daire güncelle
     */
    public function updateApartment(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/apartments', 'error', 'Geçersiz istek.');
        }
        
        $apartment = Apartment::findOrFail($id);
        $apartment->block_id = $this->input('block_id');
        $apartment->floor = $this->input('floor_number', 0);
        $apartment->apartment_number = trim($this->input('apartment_number'));
        $apartment->type = $this->input('room_count', '2+1');
        $apartment->area = $this->input('square_meters') ?: null;
        $apartment->status = $this->input('is_active', 0) ? 'dolu' : 'boş';
        $apartment->save();
        
        $this->redirectWith('/admin/apartments', 'success', 'Daire başarıyla güncellendi.');
    }
    
    // ==================== KATEGORİ YÖNETİMİ ====================
    
    /**
     * Kategori listesi
     */
    public function categories(): void {
        // Get all categories as objects
        $allCategories = Category::all('name');
        
        // Separate parent and child categories
        $categories = [];
        $parentCategories = [];
        
        foreach ($allCategories as $cat) {
            // Add ticket count data
            $ticketCount = Ticket::count(['category_id' => $cat->id]);
            $openCount = Ticket::count(['category_id' => $cat->id, 'status' => 'new']);
            
            // Convert to array and add counts
            $catData = $cat->toArray();
            $catData['ticket_count'] = $ticketCount;
            $catData['open_tickets'] = $openCount;
            
            // Create a new Category object with the data
            $catObj = new Category($catData);
            $categories[] = $catObj;
            
            // Add to parent categories list for form select
            $parentCategories[] = $catObj;
        }
        
        $this->data['categories'] = $categories;
        $this->data['parentCategories'] = $parentCategories;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.categories.index', $this->data);
    }
    
    /**
     * Kategori kaydet
     */
    public function storeCategory(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/categories', 'error', 'Geçersiz istek.');
        }
        
        Category::create([
            'name' => trim($this->input('name')),
            'description' => trim($this->input('description')),
            'icon' => $this->input('icon', 'fas fa-tag'),
            'color' => $this->input('color', '#6c757d'),
            'sla_hours' => $this->input('sla_hours', 48),
            'default_priority' => $this->input('default_priority', 'medium'),
            'auto_assign_to' => $this->input('auto_assign_to') ?: null,
            'is_active' => 1
        ]);
        
        $this->redirectWith('/admin/categories', 'success', 'Kategori başarıyla oluşturuldu.');
    }
    
    /**
     * Kategori güncelle
     */
    public function updateCategory(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/categories', 'error', 'Geçersiz istek.');
        }
        
        $category = Category::findOrFail($id);
        $category->name = trim($this->input('name'));
        $category->description = trim($this->input('description'));
        $category->icon = $this->input('icon');
        $category->color = $this->input('color');
        $category->sla_hours = $this->input('sla_hours');
        $category->default_priority = $this->input('default_priority');
        $category->auto_assign_to = $this->input('auto_assign_to') ?: null;
        $category->is_active = $this->input('is_active', 0);
        $category->save();
        
        $this->redirectWith('/admin/categories', 'success', 'Kategori başarıyla güncellendi.');
    }
    
    // ==================== TALEP YÖNETİMİ ====================
    
    /**
     * Talep listesi
     */
    public function tickets(): void {
        $filters = [
            'status' => $this->input('status'),
            'category_id' => $this->input('category_id'),
            'priority' => $this->input('priority'),
            'assigned_to' => $this->input('assigned_to'),
            'block_id' => $this->input('block_id'),
            'search' => $this->input('search')
        ];
        
        $tickets = Ticket::getFiltered(array_filter($filters), 50) ?? [];
        $categories = Category::getActiveCategories() ?? [];
        $staffMembers = User::getActiveStaffMembers() ?? [];
        $blocks = Block::getActiveBlocks() ?? [];
        
        $this->data['tickets'] = $tickets;
        $this->data['categories'] = $categories;
        $this->data['staffMembers'] = $staffMembers;
        $this->data['blocks'] = $blocks;
        $this->data['filters'] = $filters;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.tickets.index', $this->data);
    }
    
    /**
     * Talep detayı
     */
    public function ticketDetail(int $id): void {
        $ticket = Ticket::getWithDetails($id);
        if (!$ticket) {
            $this->redirectWith('/admin/tickets', 'error', 'Talep bulunamadı.');
            return;
        }
        
        $ticketObj = Ticket::find($id);
        $actions = $ticketObj ? $ticketObj->getActions() : [];
        $attachments = $ticketObj ? $ticketObj->getAttachments() : [];
        $staffMembers = User::getActiveStaffMembers() ?? [];
        
        // Eksik alanları kontrol et ve varsayılan değerler ata
        $ticket = array_merge([
            'id' => $id,
            'ticket_number' => 'T-' . str_pad($id, 6, '0', STR_PAD_LEFT),
            'title' => '',
            'description' => '',
            'status' => 'beklemede',
            'priority' => 'normal',
            'is_public' => 0,
            'user_name' => '',
            'user_phone' => '',
            'user_email' => '',
            'block_name' => '',
            'door_number' => '',
            'apartment_number' => '',
            'category_name' => '',
            'category_icon' => 'fas fa-ticket-alt',
            'category_color' => '#6c757d',
            'assigned_to' => null,
            'assigned_name' => null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'resolved_at' => null,
            'satisfaction_score' => null,
            'location_detail' => null
        ], $ticket);
        
        $this->data['ticket'] = $ticket;
        $this->data['actions'] = $actions;
        $this->data['attachments'] = $attachments;
        $this->data['staffMembers'] = $staffMembers;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.tickets.detail', $this->data);
    }
    
    /**
     * Talep ata
     */
    public function assignTicket(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->json(['success' => false, 'message' => 'Geçersiz istek.'], 400);
        }
        
        $ticket = Ticket::findOrFail($id);
        $staffId = $this->input('staff_id');
        $note = $this->input('note');
        
        if ($ticket->assignTo($staffId, Auth::id(), $note)) {
            // Atanan personelin bilgisini al
            $db = Database::getInstance();
            $staff = $db->fetchOne("SELECT id, full_name FROM users WHERE id = ?", 'i', $staffId);
            $staffName = $staff['full_name'] ?? 'Bilinmiyor';
            
            $this->json([
                'success' => true, 
                'message' => $staffName . ' personeline atandı',
                'staffName' => $staffName
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Atama sırasında bir hata oluştu.'], 500);
        }
    }
    
    /**
     * Talep durumu güncelle
     */
    public function updateTicketStatus(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->json(['success' => false, 'message' => 'Geçersiz istek.'], 400);
        }
        
        $ticket = Ticket::findOrFail($id);
        $newStatus = $this->input('status');
        $note = $this->input('note');
        
        if ($ticket->changeStatus($newStatus, Auth::id(), $note)) {
            $this->json(['success' => true, 'message' => 'Durum başarıyla güncellendi.']);
        } else {
            $this->json(['success' => false, 'message' => 'Güncelleme sırasında bir hata oluştu.'], 500);
        }
    }
    
    /**
     * Talebe yorum ekle
     */
    public function addTicketComment(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith("/admin/tickets/{$id}", 'error', 'Geçersiz istek.');
        }
        
        $ticket = Ticket::findOrFail($id);
        $comment = trim($this->input('comment'));
        $isInternal = $this->input('is_internal', 0);
        
        if (empty($comment)) {
            $this->redirectWith("/admin/tickets/{$id}", 'error', 'Yorum boş olamaz.');
        }
        
        $ticket->addAction(Auth::id(), 'comment', null, null, $comment, $isInternal);
        
        $this->redirectWith("/admin/tickets/{$id}", 'success', 'Yorum başarıyla eklendi.');
    }
    
    // ==================== DUYURU YÖNETİMİ ====================
    
    /**
     * Duyuru listesi
     */
    public function announcements(): void {
        $announcements = Announcement::all('created_at', 'DESC');
        $blocks = Block::getActiveBlocks();
        
        $this->data['announcements'] = $announcements;
        $this->data['blocks'] = $blocks;
        $this->data['csrf_token'] = $this->generateCSRFToken();
        
        $this->view('admin.announcements.index', $this->data);
    }
    
    /**
     * Duyuru kaydet
     */
    public function storeAnnouncement(): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/announcements', 'error', 'Geçersiz istek.');
        }
        
        $targetBlocks = $this->input('target_blocks');
        
        Announcement::create([
            'user_id' => Auth::id(),
            'title' => trim($this->input('title')),
            'content' => trim($this->input('content')),
            'type' => $this->input('type', 'info'),
            'target_blocks' => $targetBlocks ? json_encode($targetBlocks) : null,
            'is_active' => 1,
            'publish_at' => $this->input('publish_at') ?: null,
            'expire_at' => $this->input('expire_at') ?: null
        ]);
        
        $this->redirectWith('/admin/announcements', 'success', 'Duyuru başarıyla yayınlandı.');
    }
    
    /**
     * Duyuru güncelle
     */
    public function updateAnnouncement(int $id): void {
        if (!$this->validateCSRFToken()) {
            $this->redirectWith('/admin/announcements', 'error', 'Geçersiz istek.');
        }
        
        $announcement = Announcement::findOrFail($id);
        $targetBlocks = $this->input('target_blocks');
        
        $announcement->title = trim($this->input('title'));
        $announcement->content = trim($this->input('content'));
        $announcement->type = $this->input('type');
        $announcement->target_blocks = $targetBlocks ? json_encode($targetBlocks) : null;
        $announcement->is_active = $this->input('is_active', 0);
        $announcement->publish_at = $this->input('publish_at') ?: null;
        $announcement->expire_at = $this->input('expire_at') ?: null;
        $announcement->save();
        
        $this->redirectWith('/admin/announcements', 'success', 'Duyuru başarıyla güncellendi.');
    }
    
    /**
     * Duyuru sil
     */
    public function deleteAnnouncement(int $id): void {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();
        
        $this->redirectWith('/admin/announcements', 'success', 'Duyuru başarıyla silindi.');
    }
    
    // ==================== RAPORLAR ====================
    
    /**
     * Raporlar sayfası
     */
    public function reports(): void {
        $stats = Ticket::getDashboardStats();
        $categoryStats = Category::getStatistics();
        $blockHeatmap = Block::getTicketHeatmap();
        $dailyStats = Ticket::getDailyStats(30);
        
        // Personel performans detayları
        $staffMembers = User::getActiveStaffMembers();
        $staffPerformance = [];
        foreach ($staffMembers as $staff) {
            $staffPerformance[] = [
                'user' => $staff,
                'stats' => $staff->getPerformanceStats()
            ];
        }
        
        // En çok talep gelen daireler
        $topApartments = Apartment::getByTicketCount();
        
        $this->data['stats'] = $stats;
        $this->data['categoryStats'] = $categoryStats;
        $this->data['blockHeatmap'] = $blockHeatmap;
        $this->data['dailyStats'] = $dailyStats;
        $this->data['staffPerformance'] = $staffPerformance;
        $this->data['topApartments'] = $topApartments;
        
        $this->view('admin.reports.index', $this->data);
    }
    
    // ==================== API ====================
    
    /**
     * Bloğa ait daireleri getir (AJAX)
     */
    public function getApartmentsByBlock(): void {
        $blockId = $this->input('block_id');
        $apartments = Apartment::getByBlock($blockId);
        
        $this->json(['success' => true, 'data' => $apartments]);
    }
    
    /**
     * Rapor export (CSV)
     */
    public function exportReport(): void {
        $format = $this->input('format', 'csv');
        $startDate = $this->input('start_date', date('Y-m-01'));
        $endDate = $this->input('end_date', date('Y-m-d'));
        
        // Talep verilerini al
        $sql = "SELECT t.ticket_number, t.title, t.description, t.priority, t.status,
                       c.name as category_name, u.full_name as requester_name,
                       staff.full_name as assigned_name, b.block_name, a.door_number,
                       t.created_at, t.resolved_at, t.closed_at, t.satisfaction_score
                FROM tickets t
                LEFT JOIN categories c ON t.category_id = c.id
                LEFT JOIN users u ON t.user_id = u.id
                LEFT JOIN users staff ON t.assigned_to = staff.id
                LEFT JOIN apartments a ON t.apartment_id = a.id
                LEFT JOIN blocks b ON a.block_id = b.id
                WHERE DATE(t.created_at) BETWEEN ? AND ?
                ORDER BY t.created_at DESC";
        
        $data = Model::rawQuery($sql, [$startDate, $endDate]);
        
        if ($format === 'csv') {
            $this->exportCSV($data, "talepler_{$startDate}_{$endDate}.csv");
        } else {
            // PDF için basit HTML
            $this->exportPDF($data, $startDate, $endDate);
        }
    }
    
    /**
     * CSV Export
     */
    private function exportCSV(array $data, string $filename): void {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // BOM for Excel UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Headers
        fputcsv($output, [
            'Talep No', 'Başlık', 'Kategori', 'Öncelik', 'Durum',
            'Talep Eden', 'Atanan', 'Blok', 'Daire', 
            'Oluşturulma', 'Çözülme', 'Kapanma', 'Puan'
        ], ';');
        
        // Data
        foreach ($data as $row) {
            fputcsv($output, [
                $row['ticket_number'],
                $row['title'],
                $row['category_name'],
                $row['priority'],
                $row['status'],
                $row['requester_name'],
                $row['assigned_name'] ?? '-',
                $row['block_name'] ?? '-',
                $row['door_number'] ?? '-',
                $row['created_at'],
                $row['resolved_at'] ?? '-',
                $row['closed_at'] ?? '-',
                $row['satisfaction_score'] ?? '-'
            ], ';');
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * PDF Export (Simple HTML)
     */
    private function exportPDF(array $data, string $startDate, string $endDate): void {
        header('Content-Type: text/html; charset=utf-8');
        
        echo '<!DOCTYPE html><html><head><meta charset="utf-8">
        <title>Talep Raporu</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 12px; }
            h1 { text-align: center; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background: #f5f5f5; }
            .print-btn { margin: 20px; padding: 10px 20px; }
        </style>
        </head><body>
        <button class="print-btn" onclick="window.print()">Yazdır / PDF Kaydet</button>
        <h1>Talep Raporu</h1>
        <p>Tarih Aralığı: ' . $startDate . ' - ' . $endDate . '</p>
        <table>
            <tr>
                <th>Talep No</th><th>Başlık</th><th>Kategori</th>
                <th>Öncelik</th><th>Durum</th><th>Tarih</th>
            </tr>';
        
        foreach ($data as $row) {
            echo '<tr>
                <td>' . htmlspecialchars($row['ticket_number']) . '</td>
                <td>' . htmlspecialchars($row['title']) . '</td>
                <td>' . htmlspecialchars($row['category_name']) . '</td>
                <td>' . htmlspecialchars($row['priority']) . '</td>
                <td>' . htmlspecialchars($row['status']) . '</td>
                <td>' . htmlspecialchars($row['created_at']) . '</td>
            </tr>';
        }
        
        echo '</table></body></html>';
        exit;
    }
}
