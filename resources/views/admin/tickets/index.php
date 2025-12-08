<?php 
$pageTitle = 'Talepler';
ob_start(); 
?>

<!-- Filtreler -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <label class="form-label small">Durum</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Tümü</option>
                    <option value="new" <?= ($filters['status'] ?? '') === 'new' ? 'selected' : '' ?>>Yeni</option>
                    <option value="assigned" <?= ($filters['status'] ?? '') === 'assigned' ? 'selected' : '' ?>>Atandı</option>
                    <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>İşlemde</option>
                    <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Beklemede</option>
                    <option value="resolved" <?= ($filters['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>Çözüldü</option>
                    <option value="closed" <?= ($filters['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Kapandı</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Tümü</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Öncelik</label>
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Tümü</option>
                    <option value="low" <?= ($filters['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Düşük</option>
                    <option value="medium" <?= ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Orta</option>
                    <option value="high" <?= ($filters['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Yüksek</option>
                    <option value="urgent" <?= ($filters['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Acil</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Atanan</label>
                <select name="assigned_to" class="form-select form-select-sm">
                    <option value="">Tümü</option>
                    <?php foreach ($staffMembers as $staff): ?>
                    <option value="<?= $staff->id ?>" <?= ($filters['assigned_to'] ?? '') == $staff->id ? 'selected' : '' ?>><?= htmlspecialchars($staff->full_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Blok</label>
                <select name="block_id" class="form-select form-select-sm">
                    <option value="">Tümü</option>
                    <?php foreach ($blocks as $block): ?>
                    <option value="<?= $block->id ?>" <?= ($filters['block_id'] ?? '') == $block->id ? 'selected' : '' ?>><?= htmlspecialchars($block->name ?? 'N/A') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Arama</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Talep no, başlık..." value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter me-1"></i>Filtrele</button>
                <a href="/admin/tickets" class="btn btn-secondary btn-sm"><i class="fas fa-times me-1"></i>Temizle</a>
            </div>
        </form>
    </div>
</div>

<!-- Talep Listesi -->
<div class="card">
    <div class="card-header">
        <i class="fas fa-ticket-alt me-2"></i>Talepler
        <span class="badge bg-secondary ms-2"><?= count($tickets) ?> kayıt</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Talep No</th>
                        <th>Başlık</th>
                        <th>Talep Eden</th>
                        <th>Kategori</th>
                        <th>Konum</th>
                        <th>Öncelik</th>
                        <th>Durum</th>
                        <th>Atanan</th>
                        <th>Tarih</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tickets)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i><br>
                            Talep bulunamadı
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><code><?= $ticket['ticket_number'] ?></code></td>
                        <td>
                            <a href="/admin/tickets/<?= $ticket['id'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars(mb_substr($ticket['title'], 0, 35)) ?><?= mb_strlen($ticket['title']) > 35 ? '...' : '' ?>
                            </a>
                            <?php if ($ticket['is_public']): ?>
                            <span class="badge bg-info ms-1" title="Ortak Alan"><i class="fas fa-globe"></i></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($ticket['user_name']) ?></td>
                        <td>
                            <span style="color: <?= $ticket['category_color'] ?>">
                                <i class="<?= $ticket['category_icon'] ?> me-1"></i>
                            </span>
                            <?= htmlspecialchars($ticket['category_name']) ?>
                        </td>
                        <td><?= htmlspecialchars(($ticket['block_name'] ?? '-') . ($ticket['apartment_number'] ? ' / ' . $ticket['apartment_number'] : '')) ?></td>
                        <td><span class="badge priority-<?= $ticket['priority'] ?>"><?= ucfirst($ticket['priority']) ?></span></td>
                        <td><span class="badge status-<?= $ticket['status'] ?>"><?= ucfirst(str_replace('_', ' ', $ticket['status'])) ?></span></td>
                        <td><?= $ticket['assigned_name'] ? htmlspecialchars($ticket['assigned_name']) : '<span class="text-danger">Atanmadı</span>' ?></td>
                        <td><small><?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?></small></td>
                        <td>
                            <a href="/admin/tickets/<?= $ticket['id'] ?>" class="btn btn-sm btn-outline-primary" title="Detay">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
