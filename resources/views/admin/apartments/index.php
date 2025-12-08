<?php 
$pageTitle = 'Daire Yönetimi';
ob_start(); 
?>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i>Yeni Daire Ekle
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/apartments">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Blok *</label>
                        <select class="form-select" name="block_id" required>
                            <option value="">Seçin</option>
                            <?php foreach ($blocks as $block): ?>
                            <option value="<?= $block->id ?>"><?= htmlspecialchars($block->name ?? 'N/A') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Daire No *</label>
                        <input type="text" class="form-control" name="apartment_number" required placeholder="Ör: 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kat *</label>
                        <input type="number" class="form-control" name="floor_number" required min="0" value="0">
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Oda Sayısı</label>
                            <input type="text" class="form-control" name="room_count" placeholder="3+1">
                        </div>
                        <div class="col-6">
                            <label class="form-label">m²</label>
                            <input type="number" class="form-control" name="square_meters" step="0.01">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_common_area" id="isCommonArea">
                            <label class="form-check-label" for="isCommonArea">
                                Ortak Alan
                            </label>
                            <div class="form-text">Kapıcı dairesi, site ofisi vb.</div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i>Kaydet
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Toplu Daire Ekleme -->
        <div class="card mt-3">
            <div class="card-header">
                <i class="fas fa-layer-group me-2"></i>Toplu Daire Ekle
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/apartments/bulk">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Blok *</label>
                        <select class="form-select" name="block_id" required>
                            <option value="">Seçin</option>
                            <?php foreach ($blocks as $block): ?>
                            <option value="<?= $block->id ?>"><?= htmlspecialchars($block->name ?? 'N/A') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Başlangıç Katı</label>
                            <input type="number" class="form-control" name="start_floor" value="1" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Bitiş Katı</label>
                            <input type="number" class="form-control" name="end_floor" value="5" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kat Başına Daire</label>
                        <input type="number" class="form-control" name="apartments_per_floor" value="4" min="1">
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-magic me-1"></i>Otomatik Oluştur
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-door-open me-2"></i>Daireler</span>
                <form class="d-flex gap-2" method="GET">
                    <select class="form-select form-select-sm" name="block_id" onchange="this.form.submit()" style="width: 150px;">
                        <option value="">Tüm Bloklar</option>
                        <?php foreach ($blocks as $block): ?>
                        <option value="<?= $block->id ?>" <?= ($filters['block_id'] ?? '') == $block->id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($block->name ?? 'N/A') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Blok</th>
                                <th>Daire</th>
                                <th>Kat</th>
                                <th>m²</th>
                                <th>Sakinler</th>
                                <th>Talepler</th>
                                <th>Durum</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($apartments as $apt): ?>
                            <tr>
                                <td><?= htmlspecialchars($apt->block_name ?? 'N/A') ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($apt->apartment_number ?? 'N/A') ?></strong>
                                    <?php if (!empty($apt->is_common_area)): ?>
                                    <span class="badge bg-info ms-1">Ortak</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $apt->floor_number ?? ($apt->floor ?? 0) ?></td>
                                <td><?php 
                                    $sqm = $apt->square_meters ?? ($apt->area ?? null);
                                    echo $sqm ? number_format($sqm, 0) : '-';
                                ?></td>
                                <td>
                                    <?php if (!empty($apt->residents)): ?>
                                    <span class="badge bg-primary"><?= count(explode(',', $apt->residents)) ?></span>
                                    <small class="text-muted d-block" style="max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= htmlspecialchars($apt->residents) ?>
                                    </small>
                                    <?php else: ?>
                                    <span class="text-muted">Boş</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= $apt->ticket_count ?? 0 ?>
                                    <?php if (($apt->open_tickets ?? 0) > 0): ?>
                                    <span class="badge bg-warning"><?= $apt->open_tickets ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $status = $apt->status ?? 'boş';
                                    if ($status == 'dolu' || !empty($apt->is_active)): 
                                    ?>
                                    <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Pasif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" data-bs-target="#editAptModal<?= $apt->id ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editAptModal<?= $apt->id ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="/admin/apartments/<?= $apt->id ?>">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Daire Düzenle</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Blok</label>
                                                    <select class="form-select" name="block_id" required>
                                                        <?php foreach ($blocks as $block): ?>
                                                        <option value="<?= $block->id ?>" <?= $apt->block_id == $block->id ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($block->name ?? 'N/A') ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label">Daire No</label>
                                                        <input type="text" class="form-control" name="apartment_number" value="<?= htmlspecialchars($apt->apartment_number ?? '') ?>" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Kat</label>
                                                        <input type="number" class="form-control" name="floor_number" value="<?= $apt->floor_number ?? ($apt->floor ?? 0) ?>" required min="0">
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label">Oda Sayısı</label>
                                                        <input type="text" class="form-control" name="room_count" value="<?= htmlspecialchars($apt->room_count ?? '') ?>">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">m²</label>
                                                        <input type="number" class="form-control" name="square_meters" step="0.01" value="<?= $apt->square_meters ?? ($apt->area ?? '') ?>">
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label">Durum</label>
                                                        <select class="form-select" name="is_active">
                                                            <option value="1" <?= !empty($apt->is_active) ? 'selected' : '' ?>>Aktif</option>
                                                            <option value="0" <?= empty($apt->is_active) ? 'selected' : '' ?>>Pasif</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Tip</label>
                                                        <select class="form-select" name="is_common_area">
                                                            <option value="0" <?= empty($apt->is_common_area) ? 'selected' : '' ?>>Normal Daire</option>
                                                            <option value="1" <?= !empty($apt->is_common_area) ? 'selected' : '' ?>>Ortak Alan</option>
                                                        </select>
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
