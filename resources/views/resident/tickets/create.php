<?php 
$pageTitle = 'Yeni Talep Oluştur';
ob_start(); 
?>

<div class="row mb-3">
    <div class="col">
        <a href="/resident/tickets" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Geri
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-plus me-2"></i>Yeni Talep Oluştur
            </div>
            <div class="card-body">
                <form method="POST" action="/resident/tickets" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <!-- Kategori Seçimi -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Kategori *</label>
                        <div class="row g-2">
                            <?php foreach ($categories as $cat): ?>
                            <div class="col-md-4 col-6">
                                <div class="form-check category-card">
                                    <input class="form-check-input visually-hidden" type="radio" name="category_id" 
                                           value="<?= $cat['id'] ?? $cat->id ?>" id="cat<?= $cat['id'] ?? $cat->id ?>" required>
                                    <label class="form-check-label d-block p-3 border rounded text-center cursor-pointer" for="cat<?= $cat['id'] ?? $cat->id ?>">
                                        <?php if ($cat['icon'] ?? $cat->icon ?? false): ?>
                                        <i class="<?= htmlspecialchars($cat['icon'] ?? $cat->icon) ?> fa-2x mb-2 d-block" style="color: <?= $cat['color'] ?? $cat->color ?? '#6c757d' ?>"></i>
                                        <?php endif; ?>
                                        <span class="d-block"><?= htmlspecialchars($cat['name'] ?? $cat->name) ?></span>
                                    </label>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Konu -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konu *</label>
                        <input type="text" class="form-control" name="title" required 
                               placeholder="Talebinizi kısaca özetleyin" maxlength="200">
                        <div class="form-text">Maksimum 200 karakter</div>
                    </div>
                    
                    <!-- Açıklama -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Açıklama *</label>
                        <textarea class="form-control" name="description" rows="5" required 
                                  placeholder="Sorununuzu veya talebinizi detaylı olarak açıklayın..."></textarea>
                        <div class="form-text">Ne kadar detaylı olursanız, o kadar hızlı çözüm sağlanabilir</div>
                    </div>
                    
                    <!-- Konum -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Konum Tipi</label>
                            <select class="form-select" name="location_type" id="locationType">
                                <option value="apartment" selected>Dairem</option>
                                <option value="common">Ortak Alan</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="commonAreaField" style="display: none;">
                            <label class="form-label">Ortak Alan</label>
                            <select class="form-select" name="common_area">
                                <option value="">Seçin</option>
                                <option value="lobby">Lobi</option>
                                <option value="garden">Bahçe</option>
                                <option value="parking">Otopark</option>
                                <option value="elevator">Asansör</option>
                                <option value="stairs">Merdivenler</option>
                                <option value="roof">Çatı</option>
                                <option value="basement">Bodrum</option>
                                <option value="pool">Havuz</option>
                                <option value="gym">Spor Salonu</option>
                                <option value="playground">Çocuk Parkı</option>
                                <option value="other">Diğer</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Öncelik -->
                    <div class="mb-3">
                        <label class="form-label">Aciliyet</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="priority" value="düşük" id="prioLow">
                            <label class="btn btn-outline-secondary" for="prioLow">
                                <i class="fas fa-minus me-1"></i>Düşük
                            </label>
                            
                            <input type="radio" class="btn-check" name="priority" value="normal" id="prioMed" checked>
                            <label class="btn btn-outline-info" for="prioMed">
                                <i class="fas fa-clock me-1"></i>Normal
                            </label>
                            
                            <input type="radio" class="btn-check" name="priority" value="yüksek" id="prioHigh">
                            <label class="btn btn-outline-warning" for="prioHigh">
                                <i class="fas fa-exclamation me-1"></i>Yüksek
                            </label>
                            
                            <input type="radio" class="btn-check" name="priority" value="acil" id="prioUrg">
                            <label class="btn btn-outline-danger" for="prioUrg">
                                <i class="fas fa-fire me-1"></i>Acil
                            </label>
                        </div>
                        <div class="form-text">Acil durumlar: Su baskını, gaz kaçağı, yangın tehlikesi vb.</div>
                    </div>
                    
                    <!-- Dosya Ekleri -->
                    <div class="mb-4">
                        <label class="form-label">Fotoğraf/Dosya Ekle</label>
                        <input type="file" class="form-control" name="attachments[]" multiple accept="image/*,.pdf,.doc,.docx">
                        <div class="form-text">Maksimum 5 dosya, her biri en fazla 5MB. Desteklenen formatlar: JPG, PNG, PDF, DOC</div>
                    </div>
                    
                    <!-- Ek Bilgi -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="contact_preference" value="phone" id="contactPhone">
                            <label class="form-check-label" for="contactPhone">
                                Telefon ile ulaşılmasını tercih ediyorum
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="available_times" value="weekday" id="availWeekday">
                            <label class="form-check-label" for="availWeekday">
                                Hafta içi müsaitim
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="available_times" value="weekend" id="availWeekend">
                            <label class="form-check-label" for="availWeekend">
                                Hafta sonu müsaitim
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Talebi Gönder
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.category-card .form-check-label {
    cursor: pointer;
    transition: all 0.2s;
}
.category-card .form-check-label:hover {
    border-color: #0d6efd !important;
    background-color: #f8f9fa;
}
.category-card input:checked + .form-check-label {
    border-color: #0d6efd !important;
    background-color: #e7f1ff;
}
</style>

<script>
document.getElementById('locationType').addEventListener('change', function() {
    document.getElementById('commonAreaField').style.display = 
        this.value === 'common' ? 'block' : 'none';
});
</script>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
