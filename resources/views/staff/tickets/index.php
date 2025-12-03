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
                            <option value="assigned" <?= ($filters['status'] ?? '') == 'assigned' ? 'selected' : '' ?>>Atandı</option>
                            <option value="in_progress" <?= ($filters['status'] ?? '') == 'in_progress' ? 'selected' : '' ?>>İşlemde</option>
                            <option value="waiting" <?= ($filters['status'] ?? '') == 'waiting' ? 'selected' : '' ?>>Bekliyor</option>
                            <option value="resolved" <?= ($filters['status'] ?? '') == 'resolved' ? 'selected' : '' ?>>Çözüldü</option>
                            <option value="closed" <?= ($filters['status'] ?? '') == 'closed' ? 'selected' : '' ?>>Kapatıldı</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Öncelik</label>
                        <select class="form-select" name="priority">
                            <option value="">Tümü</option>
                            <option value="urgent" <?= ($filters['priority'] ?? '') == 'urgent' ? 'selected' : '' ?>>Acil</option>
                            <option value="high" <?= ($filters['priority'] ?? '') == 'high' ? 'selected' : '' ?>>Yüksek</option>
                            <option value="medium" <?= ($filters['priority'] ?? '') == 'medium' ? 'selected' : '' ?>>Orta</option>
                            <option value="low" <?= ($filters['priority'] ?? '') == 'low' ? 'selected' : '' ?>>Düşük</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Kategori</label>
                        <select class="form-select" name="category_id">
                            <option value="">Tümü</option>
                            <?php foreach ($categories ?? [] as $cat): ?>
                            <option value="<?= $cat->id ?>" <?= ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat->category_name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Blok</label>
                        <select class="form-select" name="block_id">
                            <option value="">Tümü</option>
                            <?php foreach ($blocks ?? [] as $block): ?>
                            <option value="<?= $block->id ?>" <?= ($filters['block_id'] ?? '') == $block->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($block->block_name) ?>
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
        <a href="?status=assigned" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'assigned' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-info"><?= $statusCounts['assigned'] ?? 0 ?></h4>
                <small class="text-muted">Atandı</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?status=in_progress" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'in_progress' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-warning"><?= $statusCounts['in_progress'] ?? 0 ?></h4>
                <small class="text-muted">İşlemde</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?status=waiting" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'waiting' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-secondary"><?= $statusCounts['waiting'] ?? 0 ?></h4>
                <small class="text-muted">Bekliyor</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?status=resolved" class="card text-decoration-none <?= ($filters['status'] ?? '') == 'resolved' ? 'border-primary' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-success"><?= $statusCounts['resolved'] ?? 0 ?></h4>
                <small class="text-muted">Çözüldü</small>
            </div>
        </a>
    </div>
    <div class="col-md-2">
        <a href="?priority=urgent" class="card text-decoration-none <?= ($filters['priority'] ?? '') == 'urgent' ? 'border-danger' : '' ?>">
            <div class="card-body text-center py-2">
                <h4 class="mb-0 text-danger"><?= $priorityCounts['urgent'] ?? 0 ?></h4>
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
                        'waiting' => 'Bekliyor',
                        'resolved' => 'Çözüldü',
                        'closed' => 'Kapatıldı'
                    ];
                    $priorityBadge = [
                        'low' => 'bg-secondary',
                        'medium' => 'bg-info',
                        'high' => 'bg-warning',
                        'urgent' => 'bg-danger'
                    ];
                    $priorityLabel = [
                        'low' => 'Düşük',
                        'medium' => 'Orta',
                        'high' => 'Yüksek',
                        'urgent' => 'Acil'
                    ];
                    ?>
                    <tr class="<?= $ticket->priority == 'urgent' ? 'table-danger' : ($ticket->priority == 'high' ? 'table-warning' : '') ?>">
                        <td><strong><?= $ticket->id ?></strong></td>
                        <td>
                            <a href="/staff/tickets/<?= $ticket->id ?>" class="text-decoration-none">
                                <?= htmlspecialchars(mb_substr($ticket->subject, 0, 50)) ?>
                                <?= mb_strlen($ticket->subject) > 50 ? '...' : '' ?>
                            </a>
                        </td>
                        <td>
                            <?php if ($ticket->category_icon): ?>
                            <i class="<?= htmlspecialchars($ticket->category_icon) ?> me-1" style="color: <?= $ticket->category_color ?? '#6c757d' ?>"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($ticket->category_name ?? '-') ?>
                        </td>
                        <td>
                            <?= htmlspecialchars($ticket->block_name ?? '-') ?>
                            <?php if ($ticket->apartment_number): ?>
                            / <?= htmlspecialchars($ticket->apartment_number) ?>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($ticket->resident_name ?? '-') ?></td>
                        <td><span class="badge <?= $statusBadge[$ticket->status] ?>"><?= $statusLabel[$ticket->status] ?></span></td>
                        <td><span class="badge <?= $priorityBadge[$ticket->priority] ?>"><?= $priorityLabel[$ticket->priority] ?></span></td>
                        <td>
                            <?php if (isset($ticket->sla_remaining_hours)): ?>
                                <?php if ($ticket->sla_remaining_hours < 0): ?>
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle"></i> Aşıldı
                                </span>
                                <?php elseif ($ticket->sla_remaining_hours < 4): ?>
                                <span class="badge bg-warning text-dark"><?= number_format($ticket->sla_remaining_hours, 1) ?>s</span>
                                <?php else: ?>
                                <span class="text-success"><?= number_format($ticket->sla_remaining_hours, 0) ?>s</span>
                                <?php endif; ?>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small><?= date('d.m.Y', strtotime($ticket->created_at)) ?></small>
                            <br>
                            <small class="text-muted"><?= date('H:i', strtotime($ticket->created_at)) ?></small>
                        </td>
                        <td>
                            <a href="/staff/tickets/<?= $ticket->id ?>" class="btn btn-sm btn-primary">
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
