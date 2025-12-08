<?php 
$pageTitle = 'Yeni Kullanıcı';
ob_start(); 
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user-plus me-2"></i>Yeni Kullanıcı Ekle
            </div>
            <div class="card-body">
                <form method="POST" action="/admin/users">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad Soyad *</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-posta *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telefon</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Şifre *</label>
                            <input type="password" class="form-control" name="password" required minlength="6">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Rol *</label>
                            <select class="form-select" name="role" id="roleSelect" required>
                                <option value="resident">Site Sakini</option>
                                <option value="staff">Personel</option>
                                <option value="admin">Yönetici</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Durum</label>
                            <select class="form-select" name="is_active">
                                <option value="1">Aktif</option>
                                <option value="0">Pasif</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Daire Seçimi (Sakin için) -->
                    <div id="apartmentSection" class="card bg-light mb-3">
                        <div class="card-body">
                            <h6 class="card-title"><i class="fas fa-home me-2"></i>Daire Bilgileri</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Blok</label>
                                    <select class="form-select" id="blockSelect" onchange="loadApartments()">
                                        <option value="">Seçiniz...</option>
                                        <?php foreach ($blocks as $block): ?>
                                        <option value="<?= $block->id ?>"><?= htmlspecialchars($block->name ?? 'N/A') ?></option>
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
                                        <option value="tenant">Kiracı</option>
                                        <option value="owner">Ev Sahibi</option>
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
                apartmentSelect.innerHTML += `<option value="${apt.id}">Kat ${apt.floor_number} / Daire ${apt.door_number}</option>`;
            });
        });
}
</script>
<?php
$scripts = ob_get_clean();

require __DIR__ . '/../../layouts/app.php';
?>
