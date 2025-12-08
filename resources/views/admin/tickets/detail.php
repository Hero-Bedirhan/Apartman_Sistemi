<?php 
$pageTitle = 'Talep Detayı - ' . $ticket['ticket_number'];
ob_start(); 
?>

<div class="row">
    <!-- Sol Kolon - Talep Bilgileri -->
    <div class="col-lg-8">
        <!-- Talep Özeti -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <code class="me-2"><?= $ticket['ticket_number'] ?></code>
                    <span class="badge status-<?= $ticket['status'] ?>"><?= ucfirst(str_replace('_', ' ', $ticket['status'])) ?></span>
                    <span class="badge priority-<?= $ticket['priority'] ?> ms-1"><?= ucfirst($ticket['priority']) ?></span>
                    <?php if ($ticket['is_public']): ?>
                    <span class="badge bg-info ms-1"><i class="fas fa-globe me-1"></i>Ortak Alan</span>
                    <?php endif; ?>
                </span>
                <a href="/admin/tickets" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Listeye Dön
                </a>
            </div>
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($ticket['title']) ?></h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
                
                <?php if ($ticket['location_detail']): ?>
                <p class="text-muted"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($ticket['location_detail']) ?></p>
                <?php endif; ?>
                
                <!-- Ekler -->
                <?php if (!empty($attachments)): ?>
                <hr>
                <h6><i class="fas fa-paperclip me-1"></i>Ekler</h6>
                <div class="list-group list-group-flush">
                    <?php foreach ($attachments as $att): ?>
                    <a href="/<?= $att['file_path'] ?>" target="_blank" class="list-group-item list-group-item-action">
                        <i class="fas fa-file me-2"></i><?= htmlspecialchars($att['file_name']) ?>
                        <small class="text-muted">(<?= number_format($att['file_size'] / 1024, 1) ?> KB)</small>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Tarihçe -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-history me-2"></i>Tarihçe
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php foreach ($actions as $action): ?>
                    <div class="timeline-item <?= $action['action_type'] ?>">
                        <div class="d-flex justify-content-between">
                            <strong><?= htmlspecialchars($action['user_name']) ?></strong>
                            <small class="text-muted"><?= date('d.m.Y H:i', strtotime($action['created_at'])) ?></small>
                        </div>
                        <div>
                            <?php 
                            $actionLabels = [
                                'created' => 'Talebi oluşturdu',
                                'assigned' => 'Talep atandı',
                                'status_changed' => 'Durumu değiştirdi: ' . ($action['old_value'] ?? '') . ' → ' . ($action['new_value'] ?? ''),
                                'comment' => 'Yorum ekledi',
                                'resolved' => 'Çözüldü olarak işaretledi',
                                'closed' => 'Talebi kapattı',
                                'rated' => 'Puanladı: ' . ($action['new_value'] ?? '') . '/5',
                                'attachment_added' => 'Dosya ekledi'
                            ];
                            echo $actionLabels[$action['action_type']] ?? $action['action_type'];
                            ?>
                            <?php if ($action['is_internal']): ?>
                            <span class="badge bg-warning text-dark ms-1">Dahili</span>
                            <?php endif; ?>
                        </div>
                        <?php if ($action['description']): ?>
                        <div class="mt-2 p-2 bg-light rounded">
                            <?= nl2br(htmlspecialchars($action['description'])) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Yorum Ekle -->
                <hr>
                <form method="POST" action="/admin/tickets/<?= $ticket['id'] ?>/comment">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="mb-3">
                        <label class="form-label">Yorum Ekle</label>
                        <textarea class="form-control" name="comment" rows="3" required placeholder="Yorum yazın..."></textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_internal" value="1" id="isInternal">
                            <label class="form-check-label" for="isInternal">
                                Dahili yorum (Sakin göremez)
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-comment me-1"></i>Yorum Ekle
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Sağ Kolon - İşlemler -->
    <div class="col-lg-4">
        <!-- Talep Bilgileri -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>Bilgiler
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted">Talep Eden:</td>
                        <td><strong><?= htmlspecialchars($ticket['user_name']) ?></strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Telefon:</td>
                        <td><?= htmlspecialchars($ticket['user_phone'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Konum:</td>
                        <td><?= htmlspecialchars(($ticket['block_name'] ?? '-') . ($ticket['door_number'] ? ' / Daire ' . $ticket['door_number'] : '')) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori:</td>
                        <td>
                            <span style="color: <?= $ticket['category_color'] ?>">
                                <i class="<?= $ticket['category_icon'] ?> me-1"></i>
                            </span>
                            <?= htmlspecialchars($ticket['category_name']) ?>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Oluşturulma:</td>
                        <td><?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted">SLA Hedefi:</td>
                        <td>
                            <?php 
                            $slaDeadline = strtotime($ticket['sla_deadline'] ?? '');
                            $now = time();
                            $isBreached = $slaDeadline && $now > $slaDeadline;
                            ?>
                            <span class="<?= $isBreached ? 'text-danger' : '' ?>">
                                <?= $ticket['sla_deadline'] ? date('d.m.Y H:i', $slaDeadline) : '-' ?>
                                <?php if ($isBreached): ?>
                                <i class="fas fa-exclamation-triangle ms-1" title="SLA Aşıldı"></i>
                                <?php endif; ?>
                            </span>
                        </td>
                    </tr>
                    <?php if ($ticket['resolved_at']): ?>
                    <tr>
                        <td class="text-muted">Çözüm Tarihi:</td>
                        <td><?= date('d.m.Y H:i', strtotime($ticket['resolved_at'])) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if ($ticket['satisfaction_score']): ?>
                    <tr>
                        <td class="text-muted">Memnuniyet:</td>
                        <td class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?= $i <= $ticket['satisfaction_score'] ? '' : 'text-secondary' ?>"></i>
                            <?php endfor; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
        
        <!-- Atama -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-cog me-2"></i>Personel Atama
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Mevcut Atanan</label>
                    <div class="p-2 bg-light rounded">
                        <?php if ($ticket['assigned_name']): ?>
                        <i class="fas fa-user me-2"></i><?= htmlspecialchars($ticket['assigned_name']) ?>
                        <?php else: ?>
                        <span class="text-danger"><i class="fas fa-user-times me-2"></i>Atanmadı</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <form id="assignForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="mb-3">
                        <label class="form-label">Yeni Personel</label>
                        <select name="staff_id" class="form-select" required>
                            <option value="">Seçiniz...</option>
                            <?php foreach ($staffMembers as $staff): ?>
                            <option value="<?= $staff->id ?>" <?= $ticket['assigned_to'] == $staff->id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($staff->full_name) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Not (Opsiyonel)</label>
                        <input type="text" name="note" class="form-control" placeholder="Atama notu...">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-user-check me-1"></i>Ata
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Durum Güncelle -->
        <div class="card">
            <div class="card-header">
                <i class="fas fa-sync-alt me-2"></i>Durum Güncelle
            </div>
            <div class="card-body">
                <form id="statusForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <div class="mb-3">
                        <label class="form-label">Yeni Durum</label>
                        <select name="status" class="form-select" required>
                            <option value="new" <?= $ticket['status'] === 'new' ? 'selected' : '' ?>>Yeni</option>
                            <option value="assigned" <?= $ticket['status'] === 'assigned' ? 'selected' : '' ?>>Atandı</option>
                            <option value="in_progress" <?= $ticket['status'] === 'in_progress' ? 'selected' : '' ?>>İşlemde</option>
                            <option value="pending" <?= $ticket['status'] === 'pending' ? 'selected' : '' ?>>Beklemede</option>
                            <option value="resolved" <?= $ticket['status'] === 'resolved' ? 'selected' : '' ?>>Çözüldü</option>
                            <option value="closed" <?= $ticket['status'] === 'closed' ? 'selected' : '' ?>>Kapandı</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama (Opsiyonel)</label>
                        <input type="text" name="note" class="form-control" placeholder="Durum açıklaması...">
                    </div>
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="fas fa-check me-1"></i>Güncelle
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();

ob_start();
?>
<script>
// Atama formu
document.getElementById('assignForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('/admin/tickets/<?= $ticket['id'] ?>/assign', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Başarılı mesaj göster
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                <strong>Başarılı!</strong> ${data.message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
            `;
            
            // Sayfanın en üstüne ekle
            document.querySelector('.row').insertBefore(alertDiv, document.querySelector('.row').firstChild);
            
            // 2 saniye sonra sayfayı yenile
            setTimeout(() => location.reload(), 2000);
        } else {
            alert(data.message || 'Bir hata oluştu');
        }
    })
    .catch(() => alert('Bir hata oluştu'));
});

// Durum formu
document.getElementById('statusForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    
    fetch('/admin/tickets/<?= $ticket['id'] ?>/status', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Bir hata oluştu');
        }
    })
    .catch(() => alert('Bir hata oluştu'));
});
</script>
<?php
$scripts = ob_get_clean();

require __DIR__ . '/../../layouts/app.php';
?>
