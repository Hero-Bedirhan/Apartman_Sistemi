<?php $pageTitle = 'Kayıt Ol'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Site Yönetim Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-card {
            max-width: 500px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }
        .register-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            text-align: center;
            padding: 2rem;
            border-radius: 1rem 1rem 0 0;
        }
        .register-body {
            padding: 2rem;
        }
        .form-floating label {
            padding-left: 1rem;
        }
        .password-requirements {
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .requirement.met {
            color: #28a745;
        }
        .requirement.unmet {
            color: #dc3545;
        }
        .requirement i {
            margin-right: 0.5rem;
            min-width: 20px;
        }
    </style>
</head>
<body>
    <div class="card register-card">
        <div class="register-header">
            <i class="fas fa-user-plus fa-3x mb-3"></i>
            <h4 class="mb-0">Site Yönetim Sistemi</h4>
            <small>Yeni Hesap Oluştur</small>
        </div>
        <div class="register-body">
            <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($flash['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($errors)): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Hatalı Alanlar:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach ($errors as $field => $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="/register" id="registerForm">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           placeholder="Adınız ve Soyadınız" required autofocus
                           value="<?= htmlspecialchars($old['full_name'] ?? '') ?>">
                    <label for="full_name"><i class="fas fa-user me-2"></i>Adınız ve Soyadınız</label>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="E-posta" required
                           value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                    <label for="email"><i class="fas fa-envelope me-2"></i>E-posta</label>
                    <small class="form-text text-muted">Bu e-posta giriş yapmak için kullanılacak</small>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder="Telefon Numarası" required
                           value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                           pattern="^[0-9\s\-\+\(\)]*$">
                    <label for="phone"><i class="fas fa-phone me-2"></i>Telefon Numarası</label>
                </div>
                
                <div class="form-floating mb-3">
                    <select class="form-select" id="role" name="role" required>
                        <option value="">-- Rolünüzü Seçiniz --</option>
                        <option value="resident" <?= ($old['role'] ?? '') === 'resident' ? 'selected' : '' ?>>
                            Site Sakini
                        </option>
                        <option value="personel" <?= ($old['role'] ?? '') === 'personel' ? 'selected' : '' ?>>
                            Personel
                        </option>
                    </select>
                    <label for="role"><i class="fas fa-id-badge me-2"></i>Rol Seçimi</label>
                    <small class="form-text text-muted">Kaydınız admin tarafından onaylanmalıdır</small>
                </div>
                
                <div id="occupancy-fields" style="display: none;">
                    <div class="form-floating mb-3">
                        <select class="form-select" id="occupancy_type" name="occupancy_type">
                            <option value="">-- Lütfen Seçiniz --</option>
                            <option value="owner" <?= ($old['occupancy_type'] ?? '') === 'owner' ? 'selected' : '' ?>>
                                Ev Sahibi
                            </option>
                            <option value="tenant" <?= ($old['occupancy_type'] ?? '') === 'tenant' ? 'selected' : '' ?>>
                                Kiracı
                            </option>
                        </select>
                        <label for="occupancy_type"><i class="fas fa-home me-2"></i>Oturma Durumu</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" id="block_id" name="block_id" 
                               placeholder="Blok No" min="1"
                               value="<?= htmlspecialchars($old['block_id'] ?? '') ?>">
                        <label for="block_id"><i class="fas fa-building me-2"></i>Blok No</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" id="apartment_number" name="apartment_number" 
                               placeholder="Daire No" min="1"
                               value="<?= htmlspecialchars($old['apartment_number'] ?? '') ?>">
                        <label for="apartment_number"><i class="fas fa-door-open me-2"></i>Daire No</label>
                    </div>
                </div>
                
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Şifre" required
                           onkeyup="checkPasswordStrength()">
                    <label for="password"><i class="fas fa-lock me-2"></i>Şifre</label>
                </div>
                
                <div id="password-requirements" class="password-requirements" style="display: none;">
                    <div class="requirement unmet" id="req-length">
                        <i class="fas fa-check-circle"></i>
                        <span>En az 8 karakter</span>
                    </div>
                    <div class="requirement unmet" id="req-upper">
                        <i class="fas fa-check-circle"></i>
                        <span>En az 1 büyük harf</span>
                    </div>
                    <div class="requirement unmet" id="req-lower">
                        <i class="fas fa-check-circle"></i>
                        <span>En az 1 küçük harf</span>
                    </div>
                    <div class="requirement unmet" id="req-number">
                        <i class="fas fa-check-circle"></i>
                        <span>En az 1 rakam</span>
                    </div>
                </div>
                
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                           placeholder="Şifre Tekrar" required>
                    <label for="password_confirm"><i class="fas fa-lock me-2"></i>Şifre Tekrar</label>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                    <label class="form-check-label" for="terms">
                        <a href="#" onclick="event.preventDefault()" class="text-decoration-none">
                            Hizmet Şartlarını
                        </a> ve 
                        <a href="#" onclick="event.preventDefault()" class="text-decoration-none">
                            Gizlilik Politikasını
                        </a> kabul ediyorum
                    </label>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                    <i class="fas fa-user-plus me-2"></i>Kayıt Ol
                </button>
            </form>
            
            <hr class="my-4">
            
            <div class="text-center">
                <p class="mb-0">
                    Zaten hesabınız mı var?
                    <a href="/login" class="text-decoration-none fw-bold">Giriş Yapın</a>
                </p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Rol seçildiğinde oturma bilgilerini göster
        document.getElementById('role').addEventListener('change', function() {
            const occupancyFields = document.getElementById('occupancy-fields');
            if (this.value === 'resident') {
                occupancyFields.style.display = 'block';
                document.getElementById('occupancy_type').required = true;
                document.getElementById('block_id').required = true;
                document.getElementById('apartment_number').required = true;
            } else {
                occupancyFields.style.display = 'none';
                document.getElementById('occupancy_type').required = false;
                document.getElementById('block_id').required = false;
                document.getElementById('apartment_number').required = false;
            }
        });
        
        // Şifre gücü kontrolü
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const requirements = document.getElementById('password-requirements');
            
            if (password.length > 0) {
                requirements.style.display = 'block';
            }
            
            // Kontroller
            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            updateRequirement('req-length', hasLength);
            updateRequirement('req-upper', hasUpper);
            updateRequirement('req-lower', hasLower);
            updateRequirement('req-number', hasNumber);
            
            // Form gönderimini engelle
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = !(hasLength && hasUpper && hasLower && hasNumber);
        }
        
        function updateRequirement(id, met) {
            const el = document.getElementById(id);
            if (met) {
                el.classList.remove('unmet');
                el.classList.add('met');
            } else {
                el.classList.add('unmet');
                el.classList.remove('met');
            }
        }
        
        // Form validasyonu
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirm').value;
            
            if (password !== passwordConfirm) {
                e.preventDefault();
                alert('Şifreler eşleşmiyor!');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Şifre en az 8 karakter olmalıdır!');
                return false;
            }
        });
    </script>
</body>
</html>
