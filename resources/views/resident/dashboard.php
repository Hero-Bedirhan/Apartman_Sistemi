<?php 
$pageTitle = 'Sakin Paneli';
ob_start(); 
?>

<!-- Hoşgeldin Mesajı -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">Hoşgeldiniz, <?= htmlspecialchars($user->full_name ?? 'Sakin') ?>!</h4>
                        <p class="mb-0 opacity-75">
                            <?= htmlspecialchars($user->block_name ?? '') ?> / Daire <?= htmlspecialchars($user->apartment_number ?? '') ?>
                        </p>
                    </div>
                    <a href="/resident/tickets/create" class="btn btn-light btn-lg">
                        <i class="fas fa-plus me-2"></i>Yeni Talep Oluştur
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- İstatistikler -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="text-primary mb-0"><?= $stats['total'] ?? 0 ?></h3>
                <small class="text-muted">Toplam Talebim</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="text-warning mb-0"><?= $stats['open'] ?? 0 ?></h3>
                <small class="text-muted">Açık Talepler</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="text-success mb-0"><?= $stats['resolved'] ?? 0 ?></h3>
                <small class="text-muted">Çözülen</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="text-info mb-0"><?= number_format($stats['avg_rating'] ?? 0, 1) ?>/5</h3>
                <small class="text-muted">Ort. Memnuniyet</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Açık Taleplerim -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-ticket-alt me-2"></i>Açık Taleplerim</span>
                <a href="/resident/tickets" class="btn btn-sm btn-outline-primary">Tümünü Gör</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($openTickets)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="text-muted mb-0">Açık talebiniz bulunmuyor</p>
                    <a href="/resident/tickets/create" class="btn btn-primary mt-3">
                        <i class="fas fa-plus me-1"></i>Yeni Talep Oluştur
                    </a>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($openTickets as $ticket): ?>
                    <?php
                    $statusBadge = [
                        'new' => 'bg-primary',
                        'assigned' => 'bg-info',
                        'in_progress' => 'bg-warning',
                        'waiting' => 'bg-secondary',
                        'resolved' => 'bg-success',
                        'closed' => 'bg-dark'
                    ];
                    $statusLabel = [
                        'new' => 'Yeni',
                        'assigned' => 'Atandı',
                        'in_progress' => 'İşlemde',
                        'waiting' => 'Yanıt Bekleniyor',
                        'resolved' => 'Çözüldü',
                        'closed' => 'Kapatıldı'
                    ];
                    ?>
                    <a href="/resident/tickets/<?= $ticket->id ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">
                                    #<?= $ticket->id ?> - <?= htmlspecialchars($ticket->subject) ?>
                                </h6>
                                <small class="text-muted">
                                    <?php if ($ticket->category_name): ?>
                                    <i class="fas fa-tag me-1"></i><?= htmlspecialchars($ticket->category_name) ?>
                                    <span class="mx-1">•</span>
                                    <?php endif; ?>
                                    <i class="fas fa-calendar me-1"></i><?= date('d.m.Y', strtotime($ticket->created_at)) ?>
                                </small>
                            </div>
                            <span class="badge <?= $statusBadge[$ticket->status] ?>"><?= $statusLabel[$ticket->status] ?></span>
                        </div>
                        <?php if ($ticket->last_update): ?>
                        <small class="text-muted d-block mt-1">
                            <i class="fas fa-clock me-1"></i>Son güncelleme: <?= date('d.m.Y H:i', strtotime($ticket->last_update)) ?>
                        </small>
                        <?php endif; ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Ortak Alan Talepleri -->
        <?php if (!empty($commonAreaTickets)): ?>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-building me-2"></i>Ortak Alan Talepleri
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($commonAreaTickets as $ticket): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1"><?= htmlspecialchars($ticket->subject) ?></h6>
                                <small class="text-muted">
                                    <?= htmlspecialchars($ticket->category_name ?? '') ?>
                                    <span class="mx-1">•</span>
                                    <?= date('d.m.Y', strtotime($ticket->created_at)) ?>
                                </small>
                            </div>
                            <span class="badge <?= $statusBadge[$ticket->status] ?? 'bg-secondary' ?>"><?= $statusLabel[$ticket->status] ?? $ticket->status ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Sağ Panel -->
    <div class="col-lg-4">
        <!-- Duyurular -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-bullhorn me-2"></i>Duyurular
            </div>
            <div class="card-body p-0">
                <?php if (empty($announcements)): ?>
                <div class="text-center py-4">
                    <p class="text-muted mb-0">Duyuru yok</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($announcements as $ann): ?>
                    <?php
                    $typeIcon = [
                        'info' => 'fa-info-circle text-info',
                        'warning' => 'fa-exclamation-triangle text-warning',
                        'urgent' => 'fa-exclamation-circle text-danger',
                        'maintenance' => 'fa-tools text-secondary'
                    ];
                    ?>
                    <div class="list-group-item">
                        <div class="d-flex align-items-start">
                            <i class="fas <?= $typeIcon[$ann->type ?? 'info'] ?> me-3 mt-1"></i>
                            <div>
                                <h6 class="mb-1">
                                    <?php if (!empty($ann->is_pinned)): ?>
                                    <i class="fas fa-thumbtack text-primary me-1"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($ann->title ?? 'Duyuru') ?>
                                </h6>
                                <p class="mb-1 small text-muted">
                                    <?= htmlspecialchars(mb_substr($ann->content ?? '', 0, 100)) ?>
                                    <?= mb_strlen($ann->content ?? '') > 100 ? '...' : '' ?>
                                </p>
                                <small class="text-muted"><?= date('d.m.Y', strtotime($ann->publish_date ?? $ann->created_at ?? date('Y-m-d'))) ?></small>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Hızlı Erişim -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i>Hızlı Erişim
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="/resident/tickets/create" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Yeni Talep Oluştur
                    </a>
                    <a href="/resident/tickets" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i>Taleplerim
                    </a>
                    <a href="/profile" class="btn btn-outline-secondary">
                        <i class="fas fa-user me-2"></i>Profilim
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Değerlendirme Bekleyenler -->
        <?php if (!empty($pendingRatings)): ?>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-star me-2"></i>Değerlendirme Bekleyen
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($pendingRatings as $ticket): ?>
                    <a href="/resident/tickets/<?= $ticket->id ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>#<?= $ticket->id ?></strong>
                                <br>
                                <small class="text-muted"><?= htmlspecialchars(mb_substr($ticket->subject, 0, 30)) ?>...</small>
                            </div>
                            <span class="text-warning">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
