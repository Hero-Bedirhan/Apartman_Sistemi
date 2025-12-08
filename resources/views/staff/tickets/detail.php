<?php 
$pageTitle = 'Talep #' . ($ticket['id'] ?? '');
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
$priorityBadge = [
    'düşük' => 'bg-secondary',
    'normal' => 'bg-info',
    'yüksek' => 'bg-warning',
    'acil' => 'bg-danger'
];
$priorityLabel = [
    'düşük' => 'Düşük',
    'normal' => 'Normal',
    'yüksek' => 'Yüksek',
    'acil' => 'Acil'
];
?>

<div class="row mb-3">
    <div class="col">
        <a href="/staff/tickets" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Geri
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Talep Detayı -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">
                        #<?= $ticket['id'] ?? '' ?> - <?= htmlspecialchars($ticket['subject'] ?? '') ?>
                    </h5>
                </div>
                <div>
                    <span class="badge <?= $statusBadge[$ticket['status'] ?? ''] ?? 'bg-secondary' ?> me-1"><?= $statusLabel[$ticket['status'] ?? ''] ?? 'Bilinmiyor' ?></span>
                    <span class="badge <?= $priorityBadge[$ticket['priority'] ?? ''] ?? 'bg-secondary' ?>"><?= $priorityLabel[$ticket['priority'] ?? ''] ?? 'Normal' ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <p class="mb-0"><?= nl2br(htmlspecialchars($ticket['description'] ?? '')) ?></p>
                </div>
                
                <?php if (!empty($attachments)): ?>
                <div class="mb-4">
                    <h6><i class="fas fa-paperclip me-1"></i>Ekler</h6>
                    <div class="row g-2">
                        <?php foreach ($attachments as $att): ?>
                        <div class="col-auto">
                            <a href="/<?= htmlspecialchars($att['file_path'] ?? '') ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-file me-1"></i><?= htmlspecialchars($att['file_name'] ?? 'Dosya') ?>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <div class="row text-muted small">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Sakin:</strong> <?= htmlspecialchars($ticket['resident_name'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Telefon:</strong> <?= htmlspecialchars($ticket['resident_phone'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Konum:</strong> <?= htmlspecialchars($ticket['block_name'] ?? '-') ?> / Daire <?= htmlspecialchars($ticket['apartment_number'] ?? '-') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Kategori:</strong> <?= htmlspecialchars($ticket['category_name'] ?? '-') ?></p>
                        <p class="mb-1"><strong>Oluşturulma:</strong> <?= isset($ticket['created_at']) ? date('d.m.Y H:i', strtotime($ticket['created_at'])) : '-' ?></p>
                        <?php if (isset($ticket['sla_remaining_hours'])): ?>
                        <p class="mb-1">
                            <strong>SLA:</strong> 
                            <?php if ($ticket['sla_remaining_hours'] < 0): ?>
                            <span class="badge bg-danger">Aşıldı!</span>
                            <?php elseif ($ticket['sla_remaining_hours'] < 4): ?>
                            <span class="badge bg-warning"><?= number_format($ticket['sla_remaining_hours'], 1) ?> saat</span>
                            <?php else: ?>
                            <span class="badge bg-success"><?= number_format($ticket['sla_remaining_hours'], 0) ?> saat</span>
                            <?php endif; ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Aktivite Geçmişi -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-history me-2"></i>Aktivite Geçmişi
            </div>
            <div class="card-body p-0">
                <?php if (empty($actions)): ?>
                <div class="text-center py-4">
                    <p class="text-muted mb-0">Henüz aktivite yok</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($actions as $action): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                            <div>
                                <?php if (($action['action_type'] ?? '') == 'status_changed'): ?>
                                <i class="fas fa-exchange-alt text-primary me-2"></i>
                                <?php elseif (($action['action_type'] ?? '') == 'comment'): ?>
                                <i class="fas fa-comment text-info me-2"></i>
                                <?php elseif (($action['action_type'] ?? '') == 'assigned'): ?>
                                <i class="fas fa-user-check text-success me-2"></i>
                                <?php else: ?>
                                <i class="fas fa-edit text-secondary me-2"></i>
                                <?php endif; ?>
                                <strong><?= htmlspecialchars($action['user_name'] ?? 'Sistem') ?></strong>
                                <?php if (($action['action_type'] ?? '') == 'comment'): ?>
                                <p class="mb-0 mt-2 ms-4 p-2 bg-light rounded"><?= nl2br(htmlspecialchars($action['description'] ?? '')) ?></p>
                                <?php else: ?>
                                - <?= htmlspecialchars($action['description'] ?? $action['action_type'] ?? '') ?>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted"><?= isset($action['created_at']) ? date('d.m.Y H:i', strtotime($action['created_at'])) : '' ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Yorum Ekle -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-comment me-2"></i>Yorum Ekle
            </div>
            <div class="card-body">
                <form method="POST" action="/staff/tickets/<?= $ticket['id'] ?? '' ?>/comment">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                    <div class="mb-3">
                        <textarea class="form-control" name="comment" rows="3" required placeholder="Yorumunuzu yazın..."></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_internal" id="isInternal">
                        <label class="form-check-label" for="isInternal">
                            İç not (sakine görünmez)
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i>Gönder
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Sağ Panel -->
    <div class="col-lg-4">
        <!-- Durum Güncelle -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-edit me-2"></i>Durumu Güncelle
            </div>
            <div class="card-body">
                <form method="POST" action="/staff/tickets/<?= $ticket['id'] ?? '' ?>/status">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?? '' ?>">
                    <div class="mb-3">
                        <label class="form-label">Yeni Durum</label>
                        <select class="form-select" name="status" required>
                            <option value="">Seçin</option>
                            <option value="beklemede" <?= ($ticket['status'] ?? '') == 'beklemede' ? 'selected' : '' ?>>Beklemede</option>
                            <option value="inceleniyor" <?= ($ticket['status'] ?? '') == 'inceleniyor' ? 'selected' : '' ?>>İnceleniyor</option>
                            <option value="devam ediyor" <?= ($ticket['status'] ?? '') == 'devam ediyor' ? 'selected' : '' ?>>Devam Ediyor</option>
                            <option value="tamamlandı" <?= ($ticket['status'] ?? '') == 'tamamlandı' ? 'selected' : '' ?>>Tamamlandı</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea class="form-control" name="note" rows="2" placeholder="İsteğe bağlı"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i>Güncelle
                    </button>
                </form>
            </div>
        </div>
        
        <!-- SLA Bilgisi -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-clock me-2"></i>SLA Bilgisi
            </div>
            <div class="card-body">
                <?php if (isset($ticket['sla_remaining_hours'])): ?>
                    <div class="text-center">
                        <?php if ($ticket['sla_remaining_hours'] < 0): ?>
                        <h3 class="text-danger mb-1">
                            <i class="fas fa-exclamation-circle"></i>
                            SLA Aşıldı!
                        </h3>
                        <p class="text-muted"><?= number_format(abs($ticket['sla_remaining_hours']), 1) ?> saat önce</p>
                        <?php elseif (in_array($ticket['status'] ?? '', ['tamamlandı', 'iptal'])): ?>
                        <h3 class="text-success mb-1">
                            <i class="fas fa-check-circle"></i>
                            Tamamlandı
                        </h3>
                        <?php else: ?>
                        <h3 class="<?= $ticket['sla_remaining_hours'] < 4 ? 'text-warning' : 'text-success' ?> mb-1">
                            <?= number_format($ticket['sla_remaining_hours'], 1) ?> saat
                        </h3>
                        <p class="text-muted mb-0">kalan süre</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                <p class="text-muted mb-0 text-center">SLA bilgisi mevcut değil</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Sakin Bilgisi -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user me-2"></i>Sakin Bilgisi
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <strong><?= htmlspecialchars($ticket['resident_name'] ?? '-') ?></strong>
                </p>
                <?php if (!empty($ticket['resident_phone'])): ?>
                <p class="mb-2">
                    <i class="fas fa-phone me-2 text-muted"></i>
                    <a href="tel:<?= $ticket['resident_phone'] ?>"><?= htmlspecialchars($ticket['resident_phone']) ?></a>
                </p>
                <?php endif; ?>
                <?php if (!empty($ticket['resident_email'])): ?>
                <p class="mb-2">
                    <i class="fas fa-envelope me-2 text-muted"></i>
                    <a href="mailto:<?= $ticket['resident_email'] ?>"><?= htmlspecialchars($ticket['resident_email']) ?></a>
                </p>
                <?php endif; ?>
                <p class="mb-0">
                    <i class="fas fa-building me-2 text-muted"></i>
                    <?= htmlspecialchars($ticket['block_name'] ?? '-') ?> / Daire <?= htmlspecialchars($ticket['apartment_number'] ?? '-') ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
