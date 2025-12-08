<?php 
$pageTitle = 'Taleplerim';
ob_start(); 
?>

<div class="row mb-4">
    <div class="col">
        <a href="/resident/tickets/create" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Yeni Talep Oluştur
        </a>
    </div>
</div>

<!-- Filtre -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Durum</label>
                        <select class="form-select" name="status">
                            <option value="">Tümü</option>
                            <option value="beklemede" <?= ($filters['status'] ?? '') == 'beklemede' ? 'selected' : '' ?>>Beklemede</option>
                            <option value="inceleniyor" <?= ($filters['status'] ?? '') == 'inceleniyor' ? 'selected' : '' ?>>İnceleniyor</option>
                            <option value="devam ediyor" <?= ($filters['status'] ?? '') == 'devam ediyor' ? 'selected' : '' ?>>Devam Ediyor</option>
                            <option value="tamamlandı" <?= ($filters['status'] ?? '') == 'tamamlandı' ? 'selected' : '' ?>>Tamamlandı</option>
                            <option value="iptal" <?= ($filters['status'] ?? '') == 'iptal' ? 'selected' : '' ?>>İptal</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id">
                            <option value="">Tümü</option>
                            <?php foreach ($categories ?? [] as $cat): ?>
                            <option value="<?= $cat['id'] ?? $cat->id ?>" <?= ($filters['category_id'] ?? '') == ($cat['id'] ?? $cat->id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name'] ?? $cat->name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Arama</label>
                        <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($filters['search'] ?? '') ?>" placeholder="Konu veya açıklama">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>Filtrele
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Talep Listesi -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-ticket-alt me-2"></i>Taleplerim</span>
        <span class="badge bg-primary"><?= count($tickets) ?> talep</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tickets)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted">Henüz talep oluşturmadınız</p>
            <a href="/resident/tickets/create" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>İlk Talebi Oluştur
            </a>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Konu</th>
                        <th>Kategori</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th>Güncelleme</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                    <?php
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
                    ?>
                    <tr>
                        <td><strong><?= $ticket['id'] ?? '-' ?></strong></td>
                        <td>
                            <a href="/resident/tickets/<?= $ticket['id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($ticket['title'] ?? '-') ?>
                            </a>
                            <?php if (($ticket['status'] ?? '') == 'resolved' && empty($ticket['satisfaction_score'])): ?>
                            <span class="badge bg-warning ms-1">Değerlendirme Bekliyor</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($ticket['category_icon'])): ?>
                            <i class="<?= htmlspecialchars($ticket['category_icon']) ?> me-1" style="color: <?= $ticket['category_color'] ?? '#6c757d' ?>"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($ticket['category_name'] ?? '-') ?>
                        </td>
                        <td>
                            <span class="badge <?= $statusBadge[$ticket['status']] ?? 'bg-secondary' ?>"><?= $statusLabel[$ticket['status']] ?? 'Bilinmiyor' ?></span>
                            <?php if (!empty($ticket['satisfaction_score'])): ?>
                            <span class="text-warning ms-1">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?= $i <= $ticket['satisfaction_score'] ? '' : '-o' ?>"></i>
                                <?php endfor; ?>
                            </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($ticket['created_at'])): ?>
                            <?= date('d.m.Y', strtotime($ticket['created_at'])) ?>
                            <br>
                            <small class="text-muted"><?= date('H:i', strtotime($ticket['created_at'])) ?></small>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($ticket['updated_at']) && $ticket['updated_at'] != $ticket['created_at']): ?>
                            <?= date('d.m.Y H:i', strtotime($ticket['updated_at'])) ?>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/resident/tickets/<?= $ticket['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
