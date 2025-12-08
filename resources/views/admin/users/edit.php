<?php 
$pageTitle = 'Kullanıcı Düzenle';
ob_start(); 
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-user-edit me-2"></i>Kullanıcı Düzenle</span>
                <form method="POST" action="/admin/users/<?= $user->id ?>/delete" class="d-inline" onsubmit="return confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?')">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fas fa-trash me-1"></i>Sil
                    </button>
                </form>
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/users/<?= $user->id ?>">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad Soyad *</label>
                            <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($user->full_name) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-posta</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user->email) ?>" disabled>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telefon</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Yeni Şifre (Değiştirmek için)</label>
                            <input type="password" class="form-control" name="password" minlength="6" placeholder="Boş bırakın değişmesin">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Rol *</label>
                            <select class="form-select" name="role" id="roleSelect" required>
                                <option value="resident" <?= $user->role === 'resident' ? 'selected' : '' ?>>Site Sakini</option>
                                <option value="personel" <?= $user->role === 'personel' ? 'selected' : '' ?>>Personel</option>
                                <option value="admin" <?= $user->role === 'admin' ? 'selected' : '' ?>>Yönetici</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Durum</label>
                            <select class="form-select" name="is_active">
                                <option value="1" <?= $user->is_active ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= !$user->is_active ? 'selected' : '' ?>>Pasif</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Daire Seçimi -->
                    <div id="apartmentSection" class="card bg-light mb-3" style="<?= $user->role !== 'resident' ? 'display:none' : '' ?>">
                        <div class="card-body">
                            <h6 class="card-title"><i class="fas fa-home me-2"></i>Daire Bilgileri</h6>
                            <?php if ($occupancy): ?>
                            <div class="alert alert-info">
                                Mevcut: <?= htmlspecialchars($occupancy['block_name']) ?> - Kat <?= $occupancy['floor_number'] ?> / Daire <?= $occupancy['door_number'] ?>
                                (<?= $occupancy['type'] === 'owner' ? 'Ev Sahibi' : 'Kiracı' ?>)
                            </div>
                            <?php endif; ?>
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Blok</label>
                                    <select class="form-select" id="blockSelect" onchange="loadApartments()">
                                        <option value="">Seçiniz...</option>
                                        <?php foreach ($blocks as $block): ?>
                                        <option value="<?= $block->id ?>" <?= ($occupancy && $occupancy['block_id'] == $block->id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($block->name ?? 'N/A') ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Daire</label>
                                    <select class="form-select" name="apartment_id" id="apartmentSelect">
                                        <option value="">Önce blok seçin</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Durum</label>
                                    <select class="form-select" name="occupancy_type">
                                        <option value="tenant" <?= ($occupancy && $occupancy['type'] === 'tenant') ? 'selected' : '' ?>>Kiracı</option>
                                        <option value="owner" <?= ($occupancy && $occupancy['type'] === 'owner') ? 'selected' : '' ?>>Ev Sahibi</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="/admin/users" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Geri
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Kaydet
                        </button>
                    </div>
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
document.getElementById('roleSelect').addEventListener('change', function() {
    document.getElementById('apartmentSection').style.display = this.value === 'resident' ? 'block' : 'none';
});

function loadApartments() {
    const blockId = document.getElementById('blockSelect').value;
    const apartmentSelect = document.getElementById('apartmentSelect');
    
    if (!blockId) {
        apartmentSelect.innerHTML = '<option value="">Önce blok seçin</option>';
        return;
    }
    
    fetch('/admin/api/apartments?block_id=' + blockId)
        .then(response => response.json())
        .then(data => {
            apartmentSelect.innerHTML = '<option value="">Seçiniz...</option>';
            data.data.forEach(apt => {
                const selected = apt.id == <?= $occupancy['apartment_id'] ?? 0 ?> ? 'selected' : '';
                apartmentSelect.innerHTML += `<option value="${apt.id}" ${selected}>Kat ${apt.floor_number} / Daire ${apt.door_number}</option>`;
            });
        });
}

// Sayfa yüklendiğinde daireleri yükle
if (document.getElementById('blockSelect').value) {
    loadApartments();
}
</script>
<?php
$scripts = ob_get_clean();

require __DIR__ . '/../../layouts/app.php';
?>
