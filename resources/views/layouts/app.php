<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= Session::get('csrf_token', '') ?>">
    <title><?= $pageTitle ?? 'Site Yönetim Sistemi' ?></title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --sidebar-width: 250px;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', Roboto, 'Noto Sans', Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji';
            background-color: #f8f9fc;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 10%, #224abe 100%);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar .brand {
            padding: 1.5rem 1rem;
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        
        .sidebar .nav-item {
            margin: 0.25rem 0.5rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1rem;
            border-radius: 0.35rem;
            transition: all 0.2s;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.15);
        }
        
        .sidebar .nav-link i {
            width: 1.5rem;
            margin-right: 0.5rem;
        }
        
        .sidebar-divider {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin: 1rem 0;
        }
        
        .sidebar-heading {
            color: rgba(255,255,255,0.5);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        
        /* Navbar */
        .topbar {
            background-color: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.15);
            padding: 0.75rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .topbar .dropdown-toggle::after {
            display: none;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 0.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,0.1);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        /* Stat Cards */
        .stat-card {
            border-left: 4px solid;
            padding: 1.25rem;
        }
        
        .stat-card.primary { border-left-color: var(--primary-color); }
        .stat-card.success { border-left-color: var(--success-color); }
        .stat-card.warning { border-left-color: var(--warning-color); }
        .stat-card.danger { border-left-color: var(--danger-color); }
        .stat-card.info { border-left-color: var(--info-color); }
        
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #5a5c69;
        }
        
        .stat-card .stat-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--secondary-color);
        }
        
        .stat-card .stat-icon {
            font-size: 2rem;
            color: #dddfeb;
        }
        
        /* Tables */
        .table th {
            font-weight: 600;
            color: #5a5c69;
            background-color: #f8f9fc;
            border-top: none;
        }
        
        /* Badge */
        .badge {
            font-weight: 500;
            padding: 0.4em 0.8em;
        }
        
        /* Priority Badges */
        .priority-low { background-color: var(--secondary-color) !important; }
        .priority-medium { background-color: var(--primary-color) !important; }
        .priority-high { background-color: var(--warning-color) !important; color: #000 !important; }
        .priority-urgent { background-color: var(--danger-color) !important; }
        
        /* Status Badges */
        .status-new { background-color: var(--primary-color) !important; }
        .status-assigned { background-color: var(--info-color) !important; }
        .status-in_progress { background-color: var(--warning-color) !important; color: #000 !important; }
        .status-pending { background-color: #6c757d !important; color: white !important; }
        .status-resolved { background-color: var(--success-color) !important; }
        .status-closed { background-color: #5a5c69 !important; }
        
        /* Alerts */
        .alert-flash {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #e3e6f0;
        }
        
        .timeline-item {
            position: relative;
            padding-bottom: 1.5rem;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -24px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--primary-color);
            border: 2px solid white;
        }
        
        .timeline-item.comment::before { background-color: var(--info-color); }
        .timeline-item.status::before { background-color: var(--warning-color); }
        .timeline-item.resolved::before { background-color: var(--success-color); }
        
        /* Rating Stars */
        .rating-stars {
            color: #ffc107;
            font-size: 1.25rem;
        }
        
        .rating-stars .fa-star { cursor: pointer; }
        .rating-stars .fa-star:hover { transform: scale(1.2); }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            
            .sidebar.show {
                width: var(--sidebar-width);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block !important;
            }
        }
        
        .sidebar-toggle {
            display: none;
        }
        
        /* Notification Badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.6rem;
        }
        
        /* Heatmap */
        .heatmap-cell {
            min-height: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            margin: 0.25rem;
            color: white;
            font-weight: 600;
        }
        
        .heat-low { background-color: #c3e6cb; color: #155724; }
        .heat-medium { background-color: #ffeeba; color: #856404; }
        .heat-high { background-color: #f5c6cb; color: #721c24; }
        .heat-critical { background-color: #dc3545; }
    </style>
</head>
<body>
    <?php 
    // Check if user is logged in
    $isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    
    // Ensure $auth is set
    if (!isset($auth) && $isLoggedIn) {
        require_once __DIR__ . '/../../../app/Auth.php';
        $auth = Auth::user();
    }
    ?>
    <?php if ($isLoggedIn && $auth): ?>
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <i class="fas fa-building me-2"></i>
            Site Yönetim
        </div>
        
        <ul class="nav flex-column mt-3">
            <?php if ($auth->role === 'admin'): ?>
            <!-- Admin Menu -->
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false ? 'active' : '' ?>" href="/admin/dashboard">
                    <i class="fas fa-tachometer-alt"></i> Ana Sayfa
                </a>
            </li>
            
            <div class="sidebar-divider"></div>
            <div class="sidebar-heading">Yönetim</div>
            
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/tickets') !== false ? 'active' : '' ?>" href="/admin/tickets">
                    <i class="fas fa-ticket-alt"></i> Talepler
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false ? 'active' : '' ?>" href="/admin/users">
                    <i class="fas fa-users"></i> Kullanıcılar
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/blocks') !== false ? 'active' : '' ?>" href="/admin/blocks">
                    <i class="fas fa-building"></i> Bloklar
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/apartments') !== false ? 'active' : '' ?>" href="/admin/apartments">
                    <i class="fas fa-door-open"></i> Daireler
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false ? 'active' : '' ?>" href="/admin/categories">
                    <i class="fas fa-tags"></i> Kategoriler
                </a>
            </li>
            
            <div class="sidebar-divider"></div>
            <div class="sidebar-heading">İletişim</div>
            
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/announcements') !== false ? 'active' : '' ?>" href="/admin/announcements">
                    <i class="fas fa-bullhorn"></i> Duyurular
                </a>
            </li>
            
            <div class="sidebar-divider"></div>
            <div class="sidebar-heading">Analiz</div>
            
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/admin/reports') !== false ? 'active' : '' ?>" href="/admin/reports">
                    <i class="fas fa-chart-bar"></i> Raporlar
                </a>
            </li>
            
            <?php elseif ($auth->role === 'personel'): ?>
            <!-- Staff Menu -->
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/staff/dashboard') !== false ? 'active' : '' ?>" href="/staff/dashboard">
                    <i class="fas fa-tachometer-alt"></i> Ana Sayfa
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/staff/tickets') !== false ? 'active' : '' ?>" href="/staff/tickets">
                    <i class="fas fa-tasks"></i> Görevlerim
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/staff/stats') !== false ? 'active' : '' ?>" href="/staff/stats">
                    <i class="fas fa-chart-line"></i> Performansım
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/staff/notifications') !== false ? 'active' : '' ?>" href="/staff/notifications">
                    <i class="fas fa-bell"></i> Bildirimler
                </a>
            </li>
            
            <?php else: ?>
            <!-- Resident Menu -->
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/resident/dashboard') !== false ? 'active' : '' ?>" href="/resident/dashboard">
                    <i class="fas fa-home"></i> Ana Sayfa
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/resident/tickets/create') !== false ? 'active' : '' ?>" href="/resident/tickets/create">
                    <i class="fas fa-plus-circle"></i> Yeni Talep
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $_SERVER['REQUEST_URI'] === '/resident/tickets' ? 'active' : '' ?>" href="/resident/tickets">
                    <i class="fas fa-list"></i> Taleplerim
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/resident/public-tickets') !== false ? 'active' : '' ?>" href="/resident/public-tickets">
                    <i class="fas fa-globe"></i> Ortak Sorunlar
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/resident/announcements') !== false ? 'active' : '' ?>" href="/resident/announcements">
                    <i class="fas fa-bullhorn"></i> Duyurular
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/resident/notifications') !== false ? 'active' : '' ?>" href="/resident/notifications">
                    <i class="fas fa-bell"></i> Bildirimler
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <nav class="topbar d-flex justify-content-between align-items-center">
            <button class="btn btn-link sidebar-toggle d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="d-flex align-items-center">
                <h5 class="mb-0 text-gray-800"><?= $pageTitle ?? 'Site Yönetim Sistemi' ?></h5>
            </div>
            
            <div class="d-flex align-items-center">
                <!-- Notifications -->
                <div class="dropdown me-3">
                    <a href="#" class="position-relative text-secondary" data-bs-toggle="dropdown">
                        <i class="fas fa-bell fa-lg"></i>
                        <?php 
                        $unread = isset($auth) && $auth ? $auth->getUnreadNotificationCount() : 0;
                        if ($unread > 0): 
                        ?>
                        <span class="badge bg-danger notification-badge"><?= $unread ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end" style="width: 300px; max-height: 400px; overflow-y: auto;">
                        <h6 class="dropdown-header">Bildirimler</h6>
                        <?php 
                        $notifications = ($auth && method_exists($auth, 'getNotifications')) ? $auth->getNotifications(5) : [];
                        if (empty($notifications)): 
                        ?>
                        <span class="dropdown-item text-muted">Bildirim yok</span>
                        <?php else: 
                            foreach ($notifications as $notif): 
                        ?>
                        <a href="<?= htmlspecialchars($notif['link'] ?? '#') ?>" 
                           class="dropdown-item notification-item <?= (!empty($notif['is_read']) ? '' : 'bg-light') ?>"
                           data-notification-id="<?= htmlspecialchars($notif['id'] ?? '') ?>">
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($notif['created_at'] ?? date('Y-m-d H:i:s'))) ?></small><br>
                            <strong><?= htmlspecialchars($notif['title'] ?? 'Bildirim') ?></strong>
                            <p class="mb-0 small text-gray-600"><?= htmlspecialchars(substr($notif['message'] ?? '', 0, 100)) ?></p>
                        </a>
                        <?php 
                            endforeach;
                        endif; 
                        ?>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-center small" href="/<?= isset($auth->role) ? $auth->role : 'resident' ?>/notifications">Tümünü Gör</a>
                    </div>
                </div>
                
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Bildirim linklerine tıklandığında bildirimi okundu olarak işaretle
                    document.querySelectorAll('.notification-item').forEach(function(notifLink) {
                        notifLink.addEventListener('click', function(e) {
                            const notificationId = this.getAttribute('data-notification-id');
                            const href = this.getAttribute('href');
                            
                            if (notificationId && href && href !== '#') {
                                // Bildirimi okundu olarak işaretle
                                fetch('/api/notifications/mark-read', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || ''
                                    },
                                    body: JSON.stringify({
                                        notification_id: notificationId
                                    })
                                }).catch(err => console.error('Bildirim işaretleme hatası:', err));
                            }
                        });
                    });
                });
                </script>
                
                <!-- User Menu -->
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                            <?= ($auth && isset($auth->full_name)) ? strtoupper(substr($auth->full_name, 0, 1)) : 'U' ?>
                        </div>
                        <span class="d-none d-md-inline text-gray-700"><?= ($auth && isset($auth->full_name)) ? htmlspecialchars($auth->full_name) : 'Kullanıcı' ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted small"><?= $auth && method_exists($auth, 'getRoleName') ? $auth->getRoleName() : '' ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i> Profilim</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/logout"><i class="fas fa-sign-out-alt me-2"></i> Çıkış</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <!-- Flash Messages -->
        <?php foreach ($flash as $type => $message): ?>
            <?php if ($message): ?>
            <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-flash alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
        <?php endforeach; ?>
        
        <!-- Page Content -->
        <div class="container-fluid px-4">
            <?= $content ?? '' ?>
        </div>
    </div>
    <?php else: ?>
    <!-- Guest Content -->
    <?= $content ?? '' ?>
    <?php endif; ?>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-hide flash messages
        setTimeout(function() {
            document.querySelectorAll('.alert-flash').forEach(function(alert) {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
    
    <?= $scripts ?? '' ?>
</body>
</html>
