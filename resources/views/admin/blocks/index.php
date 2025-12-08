<?php 
$pageTitle = 'Blok Yönetimi';
ob_start(); 
?>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i>Yeni Blok Ekle
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/blocks">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Blok Adı *</label>
                        <input type="text" class="form-control" name="block_name" required placeholder="Ör: A Blok">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Toplam Kat *</label>
                        <input type="number" class="form-control" name="total_floors" required min="1" value="1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea class="form-control" name="description" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i>Kaydet
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-building me-2"></i>Bloklar
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Blok</th>
                                <th>Kat</th>
                                <th>Daire</th>
                                <th>Sakin</th>
                                <th>Talep</th>
                                <th>Durum</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($blocks as $block): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($block->name ?? 'N/A') ?></strong>
                                    <?php if (!empty($block->description)): ?>
                                    <br><small class="text-muted"><?= htmlspecialchars($block->description) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= $block->total_floors ?? '-' ?></td>
                                <td><?= $block->stats['total_apartments'] ?? 0 ?></td>
                                <td><?= $block->stats['total_residents'] ?? 0 ?></td>
                                <td>
                                    <?= $block->stats['total_tickets'] ?? 0 ?>
                                    <?php if (($block->stats['open_tickets'] ?? 0) > 0): ?>
                                    <span class="badge bg-warning"><?= $block->stats['open_tickets'] ?> açık</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($block->is_active)): ?>
                                    <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" data-bs-target="#editModal<?= $block->id ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?= $block->id ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="/admin/blocks/<?= $block->id ?>">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Blok Düzenle</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Blok Adı</label>
                                                    <input type="text" class="form-control" name="block_name" value="<?= htmlspecialchars($block->name ?? '') ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Toplam Kat</label>
                                                    <input type="number" class="form-control" name="total_floors" value="<?= $block->total_floors ?>" required min="1">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Açıklama</label>
                                                    <textarea class="form-control" name="description" rows="2"><?= htmlspecialchars($block->description ?? '') ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Durum</label>
                                                    <select class="form-select" name="is_active">
                                                        <option value="1" <?= $block->is_active ? 'selected' : '' ?>>Aktif</option>
                                                        <option value="0" <?= !$block->is_active ? 'selected' : '' ?>>Pasif</option>
                                                    </select>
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
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
