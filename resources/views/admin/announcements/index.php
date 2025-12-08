<?php 
$pageTitle = 'Duyuru Yönetimi';
ob_start(); 
?>

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i>Yeni Duyuru Oluştur
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/announcements">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Başlık *</label>
                        <input type="text" class="form-control" name="title" required placeholder="Duyuru başlığı">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İçerik *</label>
                        <textarea class="form-control" name="content" rows="5" required placeholder="Duyuru içeriği..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tür</label>
                        <select class="form-select" name="type">
                            <option value="info">Bilgilendirme</option>
                            <option value="warning">Uyarı</option>
                            <option value="urgent">Acil</option>
                            <option value="maintenance">Bakım</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Yayın Tarihi</label>
                            <input type="datetime-local" class="form-control" name="publish_date" value="<?= date('Y-m-d\TH:i') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Bitiş Tarihi</label>
                            <input type="datetime-local" class="form-control" name="expire_date">
                            <div class="form-text">Boş = süresiz</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hedef Kitle</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="target" value="all" id="targetAll" checked>
                            <label class="form-check-label" for="targetAll">Tüm Site</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="target" value="block" id="targetBlock">
                            <label class="form-check-label" for="targetBlock">Belirli Blok</label>
                        </div>
                    </div>
                    <div class="mb-3" id="blockSelectDiv" style="display: none;">
                        <select class="form-select" name="target_block_id">
                            <option value="">Blok Seçin</option>
                            <?php foreach ($blocks as $block): ?>
                            <option value="<?= $block->id ?>"><?= htmlspecialchars($block->name ?? 'N/A') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="isPinned">
                            <label class="form-check-label" for="isPinned">
                                <i class="fas fa-thumbtack me-1"></i>Sabitlenmiş Duyuru
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="send_notification" id="sendNotif" checked>
                            <label class="form-check-label" for="sendNotif">
                                <i class="fas fa-bell me-1"></i>Bildirim Gönder
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-bullhorn me-1"></i>Duyuruyu Yayınla
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bullhorn me-2"></i>Duyurular</span>
                <div class="btn-group btn-group-sm">
                    <a href="?status=all" class="btn btn-outline-secondary <?= ($filters['status'] ?? 'all') == 'all' ? 'active' : '' ?>">Tümü</a>
                    <a href="?status=active" class="btn btn-outline-secondary <?= ($filters['status'] ?? '') == 'active' ? 'active' : '' ?>">Aktif</a>
                    <a href="?status=expired" class="btn btn-outline-secondary <?= ($filters['status'] ?? '') == 'expired' ? 'active' : '' ?>">Süresi Dolmuş</a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($announcements)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Henüz duyuru yok</p>
                </div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($announcements as $ann): ?>
                    <?php
                    $typeClass = [
                        'info' => 'border-info',
                        'warning' => 'border-warning',
                        'urgent' => 'border-danger',
                        'maintenance' => 'border-secondary'
                    ];
                    $typeIcon = [
                        'info' => 'fa-info-circle text-info',
                        'warning' => 'fa-exclamation-triangle text-warning',
                        'urgent' => 'fa-exclamation-circle text-danger',
                        'maintenance' => 'fa-tools text-secondary'
                    ];
                    $isExpired = $ann->expire_date && strtotime($ann->expire_date) < time();
                    ?>
                    <div class="list-group-item border-start border-4 <?= $typeClass[$ann->type ?? 'info'] ?> <?= $isExpired ? 'bg-light' : '' ?>">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">
                                    <i class="fas <?= $typeIcon[$ann->type ?? 'info'] ?> me-2"></i>
                                    <?php if (!empty($ann->is_pinned)): ?>
                                    <i class="fas fa-thumbtack text-primary me-1"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($ann->title ?? 'Duyuru') ?>
                                    <?php if ($isExpired): ?>
                                    <span class="badge bg-secondary ms-2">Süresi Dolmuş</span>
                                    <?php endif; ?>
                                </h6>
                                <p class="mb-1 text-muted small">
                                    <?= nl2br(htmlspecialchars(mb_substr($ann->content, 0, 200))) ?>
                                    <?= mb_strlen($ann->content) > 200 ? '...' : '' ?>
                                </p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($ann->created_by_name ?? 'Sistem') ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-calendar me-1"></i><?= date('d.m.Y H:i', strtotime($ann->publish_date ?? $ann->created_at)) ?>
                                    <?php if ($ann->target_block_id): ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-building me-1"></i><?= htmlspecialchars($ann->block_name ?? 'Blok') ?>
                                    <?php endif; ?>
                                    <?php if ($ann->expire_date): ?>
                                    <span class="mx-2">•</span>
                                    <i class="fas fa-clock me-1"></i>Bitiş: <?= date('d.m.Y', strtotime($ann->expire_date)) ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                            <div class="btn-group btn-group-sm ms-2">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editAnnModal<?= $ann->id ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAnnModal<?= $ann->id ?>">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editAnnModal<?= $ann->id ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form method="POST" action="/admin/announcements/<?= $ann->id ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Duyuru Düzenle</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Başlık</label>
                                            <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($ann->title) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">İçerik</label>
                                            <textarea class="form-control" name="content" rows="5" required><?= htmlspecialchars($ann->content) ?></textarea>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Tür</label>
                                                <select class="form-select" name="type">
                                                    <option value="info" <?= ($ann->type ?? '') == 'info' ? 'selected' : '' ?>>Bilgilendirme</option>
                                                    <option value="warning" <?= ($ann->type ?? '') == 'warning' ? 'selected' : '' ?>>Uyarı</option>
                                                    <option value="urgent" <?= ($ann->type ?? '') == 'urgent' ? 'selected' : '' ?>>Acil</option>
                                                    <option value="maintenance" <?= ($ann->type ?? '') == 'maintenance' ? 'selected' : '' ?>>Bakım</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Yayın Tarihi</label>
                                                <input type="datetime-local" class="form-control" name="publish_date" value="<?= $ann->publish_date ? date('Y-m-d\TH:i', strtotime($ann->publish_date)) : '' ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Bitiş Tarihi</label>
                                                <input type="datetime-local" class="form-control" name="expire_date" value="<?= $ann->expire_date ? date('Y-m-d\TH:i', strtotime($ann->expire_date)) : '' ?>">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="is_pinned" id="editPinned<?= $ann->id ?>" <?= $ann->is_pinned ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="editPinned<?= $ann->id ?>">Sabitlenmiş</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="is_active" id="editActive<?= $ann->id ?>" <?= $ann->is_active ? 'checked' : '' ?>>
                                                <label class="form-check-label" for="editActive<?= $ann->id ?>">Aktif</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                                        <button type="submit" class="btn btn-primary">Kaydet</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteAnnModal<?= $ann->id ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="/admin/announcements/<?= $ann->id ?>/delete">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Duyuru Sil</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Bu duyuruyu silmek istediğinizden emin misiniz?</p>
                                        <p class="fw-bold"><?= htmlspecialchars($ann->title) ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                                        <button type="submit" class="btn btn-danger">Sil</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('input[name="target"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.getElementById('blockSelectDiv').style.display = 
            this.value === 'block' ? 'block' : 'none';
    });
});
</script>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
