<?php 
$pageTitle = 'Talep #' . ($ticket['id'] ?? $ticket->id);
ob_start(); 

$statusBadge = [
    'beklemede' => 'bg-primary',
    'inceleniyor' => 'bg-info',
    'devam ediyor' => 'bg-warning',
    'tamamlandı' => 'bg-success',
    'iptal' => 'bg-dark'
];
$statusLabel = [
    'beklemede' => 'Beklemede',
    'inceleniyor' => 'İnceleniyor',
    'devam ediyor' => 'Devam Ediyor',
    'tamamlandı' => 'Tamamlandı',
    'iptal' => 'İptal'
];
$priorityLabel = [
    'düşük' => 'Düşük',
    'normal' => 'Normal',
    'yüksek' => 'Yüksek',
    'acil' => 'Acil'
];

// Array veya object olabilir
$ticketId = $ticket['id'] ?? $ticket->id;
$ticketTitle = $ticket['title'] ?? $ticket->title;
$ticketDescription = $ticket['description'] ?? $ticket->description;
$ticketStatus = $ticket['status'] ?? $ticket->status;
$ticketPriority = $ticket['priority'] ?? $ticket->priority;
$ticketCreatedAt = $ticket['created_at'] ?? $ticket->created_at;
$ticketCategoryName = $ticket['category_name'] ?? $ticket->category_name ?? '-';
$ticketAssignedName = $ticket['assigned_name'] ?? $ticket->assigned_name ?? null;
?>

<div class="row mb-3">
    <div class="col">
        <a href="/resident/tickets" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Taleplerime Dön
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Talep Detayı -->
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        #<?= $ticketId ?> - <?= htmlspecialchars($ticketTitle) ?>
                    </h5>
                    <span class="badge <?= $statusBadge[$ticketStatus] ?? 'bg-secondary' ?> fs-6"><?= $statusLabel[$ticketStatus] ?? 'Bilinmiyor' ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($ticketDescription) ?></p>
                </div>
                
                <?php if (!empty($attachments)): ?>
                <div class="mb-4">
                    <h6><i class="fas fa-paperclip me-1"></i>Ekler</h6>
                    <div class="row g-2">
                        <?php foreach ($attachments as $att): ?>
                        <div class="col-auto">
                            <?php if (in_array($att->mime_type, ['image/jpeg', 'image/png', 'image/gif'])): ?>
                            <a href="/uploads/tickets/<?= $att->file_path ?>" target="_blank" class="d-block">
                                <img src="/uploads/tickets/<?= $att->file_path ?>" alt="" class="img-thumbnail" style="max-height: 100px;">
                            </a>
                            <?php else: ?>
                            <a href="/uploads/tickets/<?= $att->file_path ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-file me-1"></i><?= htmlspecialchars($att->original_name ?? 'Dosya') ?>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p class="mb-1"><i class="fas fa-tag me-2"></i><strong>Kategori:</strong> <?= htmlspecialchars($ticketCategoryName) ?></p>
                        <p class="mb-1"><i class="fas fa-flag me-2"></i><strong>Öncelik:</strong> <?= $priorityLabel[$ticketPriority] ?? $ticketPriority ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><i class="fas fa-calendar me-2"></i><strong>Oluşturulma:</strong> <?= date('d.m.Y H:i', strtotime($ticketCreatedAt)) ?></p>
                        <?php if ($ticketAssignedName): ?>
                        <p class="mb-1"><i class="fas fa-user-check me-2"></i><strong>Atanan:</strong> <?= htmlspecialchars($ticketAssignedName) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Aktivite ve Yanıtlar -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-comments me-2"></i>Yanıtlar ve Güncellemeler
            </div>
            <div class="card-body p-0">
                <?php if (empty($actions)): ?>
                <div class="text-center py-4">
                    <i class="fas fa-hourglass-half fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">Henüz bir güncelleme yok</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($actions as $action): ?>
                    <?php if ($action->is_internal) continue; // İç notları gösterme ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between mb-2">
                            <div>
                                <?php if ($action->action_type == 'comment'): ?>
                                <i class="fas fa-comment text-primary me-2"></i>
                                <?php elseif ($action->action_type == 'status_change'): ?>
                                <i class="fas fa-exchange-alt text-info me-2"></i>
                                <?php else: ?>
                                <i class="fas fa-bell text-secondary me-2"></i>
                                <?php endif; ?>
                                <strong><?= htmlspecialchars($action->user_name ?? 'Sistem') ?></strong>
                                <?php if ($action->user_role == 'staff' || $action->user_role == 'admin'): ?>
                                <span class="badge bg-secondary ms-1">Yönetim</span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($action->created_at)) ?></small>
                        </div>
                        <?php if ($action->action_type == 'comment' && $action->comment): ?>
                        <p class="mb-0 ms-4 p-2 bg-light rounded"><?= nl2br(htmlspecialchars($action->comment)) ?></p>
                        <?php elseif ($action->action_type == 'status_change'): ?>
                        <p class="mb-0 ms-4 text-muted">Durum güncellendi: <?= htmlspecialchars($action->action_details ?? '') ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Mesaj Gönder -->
        <?php if (!in_array($ticketStatus, ['iptal', 'tamamlandı'])): ?>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-reply me-2"></i>Mesaj Gönder
            </div>
            <div class="card-body">
                <form method="POST" action="/resident/tickets/<?= $ticketId ?>/comment">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="mb-3">
                        <textarea class="form-control" name="comment" rows="3" required placeholder="Mesajınızı yazın..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i>Gönder
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Sağ Panel -->
    <div class="col-lg-4">
        <!-- Durum Zaman Çizelgesi -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-clock me-2"></i>Süreç
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    $steps = [
                        'beklemede' => ['icon' => 'fa-plus-circle', 'label' => 'Oluşturuldu'],
                        'inceleniyor' => ['icon' => 'fa-user-check', 'label' => 'İnceleniyor'],
                        'devam ediyor' => ['icon' => 'fa-spinner', 'label' => 'Devam Ediyor'],
                        'tamamlandı' => ['icon' => 'fa-check-circle', 'label' => 'Tamamlandı'],
                        'iptal' => ['icon' => 'fa-times-circle', 'label' => 'İptal']
                    ];
                    $currentIndex = array_search($ticketStatus, array_keys($steps));
                    if ($currentIndex === false) $currentIndex = 0;
                    $i = 0;
                    ?>
                    <?php foreach ($steps as $status => $info): ?>
                    <div class="timeline-item <?= $i <= $currentIndex ? 'active' : '' ?>">
                        <div class="timeline-icon">
                            <i class="fas <?= $info['icon'] ?>"></i>
                        </div>
                        <div class="timeline-content">
                            <strong><?= $info['label'] ?></strong>
                            <?php if ($i == $currentIndex): ?>
                            <span class="badge bg-primary ms-1">Şu an</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php $i++; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Talep Durumu -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Talep Bilgileri
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Durum:</strong> <span class="badge <?= $statusBadge[$ticketStatus] ?? 'bg-secondary' ?>"><?= $statusLabel[$ticketStatus] ?? 'Bilinmiyor' ?></span></p>
                <p class="mb-2"><strong>Öncelik:</strong> <?= $priorityLabel[$ticketPriority] ?? $ticketPriority ?></p>
                <p class="mb-0"><strong>Oluşturulma:</strong> <?= date('d.m.Y H:i', strtotime($ticketCreatedAt)) ?></p>
            </div>
        </div>
        
        <?php if ($ticketStatus == 'tamamlandı'): ?>
        <div class="alert alert-success mt-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>Talebiniz tamamlandı!
        </div>
        <?php endif; ?>
        
        <?php if ($ticketStatus == 'beklemede'): ?>
        <div class="alert alert-info mt-3" role="alert">
            <i class="fas fa-clock me-2"></i>Talebiniz inceleniyor...
        </div>
        <?php endif; ?>
        
        <div class="card mt-3">
            <div class="card-body text-center">
                <p class="text-muted mb-0"><small>Talebinizle ilgili güncellemeler size bildirilecektir.</small></p>
            </div>
        </div>
    </div>
</div>

<style>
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
    background: #dee2e6;
}
.timeline-item {
    position: relative;
    padding-bottom: 15px;
}
.timeline-item.active .timeline-icon {
    background: #0d6efd;
    color: white;
}
.timeline-item.active::before {
    background: #0d6efd;
}
.timeline-icon {
    position: absolute;
    left: -30px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
}
.rating-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
}
.rating-stars input {
    display: none;
}
.rating-stars label {
    cursor: pointer;
    font-size: 2rem;
    color: #dee2e6;
    padding: 0 5px;
}
.rating-stars input:checked ~ label,
.rating-stars label:hover,
.rating-stars label:hover ~ label {
    color: #ffc107;
}
</style>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
