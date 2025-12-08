<?php 
$pageTitle = 'Profilim';
ob_start(); 
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-user me-2"></i>Profil Bilgileri
            </div>
            <div class="card-body">
                <form method="POST" action="/profile">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad Soyad</label>
                            <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($user->full_name) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-posta</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user->email) ?>" disabled>
                            <small class="text-muted">E-posta değiştirilemez</small>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telefon</label>
                            <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($user->phone ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rol</label>
                            <input type="text" class="form-control" value="<?= $user->getRoleName() ?>" disabled>
                        </div>
                    </div>
                    
                    <?php if ($occupancy): ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Daire</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($occupancy['block_name'] . ' - Kat ' . $occupancy['floor_number'] . ' / Daire ' . $occupancy['door_number']) ?>" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Durum</label>
                            <input type="text" class="form-control" value="<?= $occupancy['type'] === 'owner' ? 'Ev Sahibi' : 'Kiracı' ?>" disabled>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <hr class="my-4">
                    
                    <h6 class="mb-3"><i class="fas fa-key me-2"></i>Şifre Değiştir</h6>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Mevcut Şifre</label>
                            <input type="password" class="form-control" name="current_password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Yeni Şifre</label>
                            <input type="password" class="form-control" name="new_password">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Yeni Şifre (Tekrar)</label>
                            <input type="password" class="form-control" name="confirm_password">
                        </div>
                    </div>
                    <small class="text-muted">Şifre değiştirmek istemiyorsanız bu alanları boş bırakın.</small>
                    
                    <hr class="my-4">
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Kaydet
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
