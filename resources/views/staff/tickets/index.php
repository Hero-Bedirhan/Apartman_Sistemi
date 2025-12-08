<?php 
$pageTitle = 'Taleplerim';
ob_start(); 
?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-filter me-2"></i>Filtrele
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-2">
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
                    <div class="col-md-2">
                        <label class="form-label">Öncelik</label>
                        <select class="form-select" name="priority">
                            <option value="">Tümü</option>
                            <option value="acil" <?= ($filters['priority'] ?? '') == 'acil' ? 'selected' : '' ?>>Acil</option>
                            <option value="yüksek" <?= ($filters['priority'] ?? '') == 'yüksek' ? 'selected' : '' ?>>Yüksek</option>
                            <option value="normal" <?= ($filters['priority'] ?? '') == 'normal' ? 'selected' : '' ?>>Normal</option>
                            <option value="düşük" <?= ($filters['priority'] ?? '') == 'düşük' ? 'selected' : '' ?>>Düşük</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id">
                            <option value="">Tümü</option>
                            <?php foreach ($categories ?? [] as $cat): ?>
                            <option value="<?= $cat['id'] ?? '' ?>" <?= ($filters['category_id'] ?? '') == ($cat['id'] ?? '') ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name'] ?? '') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Blok</label>
                        <select class="form-select" name="block_id">
                            <option value="">Tümü</option>
                            <?php foreach ($blocks ?? [] as $block): ?>
                            <option value="<?= $block['id'] ?? '' ?>" <?= ($filters['block_id'] ?? '') == ($block['id'] ?? '') ? 'selected' : '' ?>>
                                <?= htmlspecialchars($block['name'] ?? 'N/A') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Sıralama</label>
                        <select class="form-select" name="sort">
                            <option value="priority" <?= ($filters['sort'] ?? '') == 'priority' ? 'selected' : '' ?>>Öncelik</option>
                            <option value="created" <?= ($filters['sort'] ?? '') == 'created' ? 'selected' : '' ?>>Tarih</option>
                            <option value="sla" <?= ($filters['sort'] ?? '') == 'sla' ? 'selected' : '' ?>>SLA</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>Filtrele
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Hızlı İstatistikler -->
<div class="row mb-4">
    <div class="col-md-2">
        <a href="?status=beklemede" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'beklemede' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-info"><?= $statusCounts['beklemede'] ?? 0 ?></h4>
                <small class="text-muted">Beklemede</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?status=inceleniyor" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'inceleniyor' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-warning"><?= $statusCounts['inceleniyor'] ?? 0 ?></h4>
                <small class="text-muted">Inceleniyor</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?status=devam ediyor" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'devam ediyor' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-secondary"><?= $statusCounts['devam ediyor'] ?? 0 ?></h4>
                <small class="text-muted">Devam Ediyor</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?status=tamamlandı" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'tamamlandı' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-success"><?= $statusCounts['tamamlandı'] ?? 0 ?></h4>
                <small class="text-muted">Tamamlandı</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?priority=acil" class="card text-decoration-none <?= ($filters['priority'] ?? '') == 'acil' ? 'border-danger' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-danger"><?= $priorityCounts['acil'] ?? 0 ?></h4>
                <small class="text-muted">Acil</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?sla=breached" class="card text-decoration-none <?= ($filters['sla'] ?? '') == 'breached' ? 'border-danger' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-danger"><?= $slaCounts['breached'] ?? 0 ?></h4>
                <small class="text-muted">SLA Aşımı</small>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-ticket-alt me-2"></i>Talepler</span>
        <span class="badge bg-primary"><?= count($tickets) ?> talep</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($tickets)): ?>
        <div class="text-center py-5">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <p class="text-muted">Talep bulunamadı</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Konu</th>
                        <th>Kategori</th>
                        <th>Konum</th>
                        <th>Sakin</th>
                        <th>Durum</th>
                        <th>Öncelik</th>
                        <th>SLA</th>
                        <th>Tarih</th>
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
                    <tr class="<?= ($ticket['priority'] ?? '') == 'acil' ? 'table-danger' : (($ticket['priority'] ?? '') == 'yüksek' ? 'table-warning' : '') ?>">
                        <td><strong><?= $ticket['id'] ?? '' ?></strong></td>
                        <td>
                            <a href="/staff/tickets/<?= $ticket['id'] ?? '' ?>" class="text-decoration-none">
                                <?= htmlspecialchars(mb_substr($ticket['subject'] ?? '', 0, 50)) ?>
                                <?= mb_strlen($ticket['subject'] ?? '') > 50 ? '...' : '' ?>
                            </a>
                        </td>
                        <td>
                            <?php if (!empty($ticket['category_icon'])): ?>
                            <i class="<?= htmlspecialchars($ticket['category_icon']) ?> me-1" style="color: <?= $ticket['category_color'] ?? '#6c757d' ?>"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($ticket['category_name'] ?? '-') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($ticket['block_name'] ?? '-') ?>
                            <?php if (!empty($ticket['apartment_number'])): ?>
                            / <?= htmlspecialchars($ticket['apartment_number']) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($ticket['resident_name'] ?? '-') ?></td>
                        <td><span class="badge <?= $statusBadge[$ticket['status'] ?? ''] ?? 'bg-secondary' ?>"><?= $statusLabel[$ticket['status'] ?? ''] ?? 'Bilinmiyor' ?></span></td>
                        <td><span class="badge <?= $priorityBadge[$ticket['priority'] ?? ''] ?? 'bg-secondary' ?>"><?= $priorityLabel[$ticket['priority'] ?? ''] ?? 'Bilinmiyor' ?></span></td>
                        <td>
                            <?php if (isset($ticket['sla_remaining_hours'])): ?>
                                <?php if ($ticket['sla_remaining_hours'] < 0): ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Aşıldı
                                </span>
                                <?php elseif ($ticket['sla_remaining_hours'] < 4): ?>
                                <span class="badge bg-warning text-dark"><?= number_format($ticket['sla_remaining_hours'], 1) ?>s</span>
                                <?php else: ?>
                                <span class="text-success"><?= number_format($ticket['sla_remaining_hours'], 0) ?>s</span>
                                <?php endif; ?>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small><?= isset($ticket['created_at']) ? date('d.m.Y', strtotime($ticket['created_at'])) : '-' ?></small>
                            <br>
                            <small class="text-muted"><?= isset($ticket['created_at']) ? date('H:i', strtotime($ticket['created_at'])) : '-' ?></small>
                        </td>
                        <td>
                            <a href="/staff/tickets/<?= $ticket['id'] ?? '' ?>" class="btn btn-sm btn-primary">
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
