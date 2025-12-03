<?php 
$pageTitle = 'Kategori Yönetimi';
ob_start(); 
?>

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i>Yeni Kategori Ekle
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/categories">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori Adı *</label>
                        <input type="text" class="form-control" name="name" required placeholder="Ör: Elektrik">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Üst Kategori</label>
                        <select class="form-select" name="parent_id">
                            <option value="">Ana Kategori</option>
                            <?php foreach ($parentCategories as $parent): ?>
                            <option value="<?= $parent->id ?>"><?= htmlspecialchars($parent->name ?? 'N/A') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İkon</label>
                        <input type="text" class="form-control" name="icon" placeholder="fas fa-bolt">
                        <div class="form-text">Font Awesome ikon sınıfı</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Renk</label>
                        <input type="color" class="form-control form-control-color" name="color" value="#6c757d">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">SLA Süresi (Saat)</label>
                        <input type="number" class="form-control" name="sla_hours" min="1" value="48">
                        <div class="form-text">Talebin çözülmesi gereken maksimum süre</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Varsayılan Öncelik</label>
                        <select class="form-select" name="default_priority">
                            <option value="low">Düşük</option>
                            <option value="medium" selected>Orta</option>
                            <option value="high">Yüksek</option>
                            <option value="urgent">Acil</option>
                        </select>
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
                <i class="fas fa-tags me-2"></i>Kategoriler
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>SLA</th>
                                <th>Öncelik</th>
                                <th>Talep</th>
                                <th>Durum</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($category->parent_id)): ?>
                                    <span class="text-muted ms-3">└</span>
                                    <?php endif; ?>
                                    <?php if (!empty($category->icon)): ?>
                                    <i class="<?= htmlspecialchars($category->icon ?? 'fas fa-tag') ?> me-2" style="color: <?= htmlspecialchars($category->color ?? '#6c757d') ?>"></i>
                                    <?php endif; ?>
                                    <strong><?= htmlspecialchars($category->name ?? 'N/A') ?></strong>
                                    <?php if (!empty($category->description)): ?>
                                    <br><small class="text-muted ms-<?= !empty($category->parent_id) ? '4' : '0' ?>"><?= htmlspecialchars($category->description ?? '') ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($category->sla_hours)): ?>
                                    <?= (int)($category->sla_hours ?? 0) ?>h
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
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
                                    <span class="badge <?= $priorityBadge[$category->default_priority ?? 'medium'] ?>">
                                        <?= $priorityLabel[$category->default_priority ?? 'medium'] ?>
                                    </span>
                                </td>
                                <td>
                                    <?= $category->ticket_count ?? 0 ?>
                                    <?php if (($category->open_tickets ?? 0) > 0): ?>
                                    <span class="badge bg-warning"><?= $category->open_tickets ?> açık</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($category->is_active): ?>
                                    <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">Pasif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" data-bs-target="#editCatModal<?= $category->id ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Edit Modal -->
                            <div class="modal fade" id="editCatModal<?= $category->id ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="POST" action="/admin/categories/<?= $category->id ?>">
                                            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Kategori Düzenle</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Kategori Adı</label>
                                                    <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($category->name ?? '') ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Üst Kategori</label>
                                                    <select class="form-select" name="parent_id">
                                                        <option value="">Ana Kategori</option>
                                                        <?php foreach ($parentCategories as $parent): ?>
                                                        <?php if ($parent->id != $category->id): ?>
                                                        <option value="<?= $parent->id ?>" <?= (!empty($category->parent_id) && $category->parent_id == $parent->id) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($parent->name ?? 'N/A') ?>
                                                        </option>
                                                        <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-8">
                                                        <label class="form-label">İkon</label>
                                                        <input type="text" class="form-control" name="icon" value="<?= htmlspecialchars($category->icon ?? '') ?>">
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Renk</label>
                                                        <input type="color" class="form-control form-control-color w-100" name="color" value="<?= $category->color ?? '#6c757d' ?>">
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label">SLA (Saat)</label>
                                                        <input type="number" class="form-control" name="sla_hours" value="<?= $category->sla_hours ?? '' ?>">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Öncelik</label>
                                                        <select class="form-select" name="default_priority">
                                                            <option value="low" <?= ($category->default_priority ?? '') == 'low' ? 'selected' : '' ?>>Düşük</option>
                                                            <option value="medium" <?= ($category->default_priority ?? 'medium') == 'medium' ? 'selected' : '' ?>>Orta</option>
                                                            <option value="high" <?= ($category->default_priority ?? '') == 'high' ? 'selected' : '' ?>>Yüksek</option>
                                                            <option value="urgent" <?= ($category->default_priority ?? '') == 'urgent' ? 'selected' : '' ?>>Acil</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Açıklama</label>
                                                    <textarea class="form-control" name="description" rows="2"><?= htmlspecialchars($category->description ?? '') ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Durum</label>
                                                    <select class="form-select" name="is_active">
                                                        <option value="1" <?= $category->is_active ? 'selected' : '' ?>>Aktif</option>
                                                        <option value="0" <?= !$category->is_active ? 'selected' : '' ?>>Pasif</option>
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
