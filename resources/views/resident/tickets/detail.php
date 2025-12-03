<?php 
$pageTitle = 'Talep #' . $ticket->id;
ob_start(); 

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
    'in_progress' => 'İşleniyor',
    'waiting' => 'Yanıt Bekleniyor',
    'resolved' => 'Çözüldü',
    'closed' => 'Kapatıldı'
];
$priorityLabel = [
    'low' => 'Normal',
    'medium' => 'Orta',
    'high' => 'Yüksek',
    'urgent' => 'Acil'
];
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
                        #<?= $ticket->id ?> - <?= htmlspecialchars($ticket->subject) ?>
                    </h5>
                    <span class="badge <?= $statusBadge[$ticket->status] ?> fs-6"><?= $statusLabel[$ticket->status] ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($ticket->description) ?></p>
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
                        <p class="mb-1"><i class="fas fa-tag me-2"></i><strong>Kategori:</strong> <?= htmlspecialchars($ticket->category_name ?? '-') ?></p>
                        <p class="mb-1"><i class="fas fa-flag me-2"></i><strong>Öncelik:</strong> <?= $priorityLabel[$ticket->priority] ?? $ticket->priority ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><i class="fas fa-calendar me-2"></i><strong>Oluşturulma:</strong> <?= date('d.m.Y H:i', strtotime($ticket->created_at)) ?></p>
                        <?php if ($ticket->assigned_to_name): ?>
                        <p class="mb-1"><i class="fas fa-user-check me-2"></i><strong>Atanan:</strong> <?= htmlspecialchars($ticket->assigned_to_name) ?></p>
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
        <?php if (!in_array($ticket->status, ['closed'])): ?>
        <div class="card">
            <div class="card-header">
                <i class="fas fa-reply me-2"></i>Mesaj Gönder
            </div>
            <div class="card-body">
                <form method="POST" action="/resident/tickets/<?= $ticket->id ?>/comment">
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
                        'new' => ['icon' => 'fa-plus-circle', 'label' => 'Oluşturuldu'],
                        'assigned' => ['icon' => 'fa-user-check', 'label' => 'Atandı'],
                        'in_progress' => ['icon' => 'fa-spinner', 'label' => 'İşleniyor'],
                        'resolved' => ['icon' => 'fa-check-circle', 'label' => 'Çözüldü'],
                        'closed' => ['icon' => 'fa-lock', 'label' => 'Kapatıldı']
                    ];
                    $currentIndex = array_search($ticket->status, array_keys($steps));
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
        
        <!-- Değerlendirme (Çözüldüyse) -->
        <?php if ($ticket->status == 'resolved' && !$ticket->satisfaction_rating): ?>
        <div class="card mb-4 border-warning">
            <div class="card-header bg-warning text-dark">
                <i class="fas fa-star me-2"></i>Talebinizi Değerlendirin
            </div>
            <div class="card-body">
                <form method="POST" action="/resident/tickets/<?= $ticket->id ?>/rate">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="mb-3 text-center">
                        <div class="rating-stars">
                            <?php for($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                            <label for="star<?= $i ?>"><i class="fas fa-star"></i></label>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="feedback" rows="2" placeholder="Görüşleriniz (isteğe bağlı)"></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-paper-plane me-1"></i>Değerlendir
                    </button>
                </form>
            </div>
        </div>
        <?php elseif ($ticket->satisfaction_rating): ?>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-star me-2"></i>Değerlendirmeniz
            </div>
            <div class="card-body text-center">
                <div class="text-warning mb-2">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star<?= $i <= $ticket->satisfaction_rating ? '' : ' text-muted' ?> fa-2x"></i>
                    <?php endfor; ?>
                </div>
                <?php if ($ticket->satisfaction_comment): ?>
                <p class="text-muted small mb-0">"<?= htmlspecialchars($ticket->satisfaction_comment) ?>"</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Talebi Kapat -->
        <?php if ($ticket->status == 'resolved'): ?>
        <div class="card">
            <div class="card-body">
                <form method="POST" action="/resident/tickets/<?= $ticket->id ?>/close">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check me-1"></i>Çözüldü, Talebi Kapat
                    </button>
                </form>
                <hr>
                <form method="POST" action="/resident/tickets/<?= $ticket->id ?>/reopen">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="mb-2">
                        <textarea class="form-control form-control-sm" name="reason" rows="2" placeholder="Yeniden açma sebebi"></textarea>
                    </div>
                    <button type="submit" class="btn btn-outline-warning w-100 btn-sm">
                        <i class="fas fa-undo me-1"></i>Sorun Çözülmedi
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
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
