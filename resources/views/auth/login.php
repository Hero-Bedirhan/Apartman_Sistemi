<?php $pageTitle = 'Giriş Yap / Kayıt Ol'; ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap / Kayıt Ol - Site Yönetim Sistemi</title>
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
        .auth-card {
            max-width: 480px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }
        .auth-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            text-align: center;
            padding: 2rem;
            border-radius: 1rem 1rem 0 0;
        }
        .auth-body {
            padding: 2rem;
        }
        .form-floating label {
            padding-left: 1rem;
        }
        .nav-tabs {
            border-bottom: 2px solid #4e73df;
        }
        .nav-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 600;
            padding: 1rem 1.5rem;
            transition: all 0.3s;
        }
        .nav-tabs .nav-link:hover {
            border: none;
            color: #4e73df;
        }
        .nav-tabs .nav-link.active {
            border: none;
            border-bottom: 3px solid #4e73df;
            color: #4e73df;
            background: transparent;
        }
        .tab-content {
            padding-top: 1.5rem;
        }
        .password-requirements {
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }
        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 0.25rem;
        }
        .requirement.met {
            color: #28a745;
        }
        .requirement.unmet {
            color: #dc3545;
        }
        .requirement i {
            margin-right: 0.5rem;
            min-width: 16px;
            font-size: 0.75rem;
        }
        .demo-accounts {
            background: #f8f9fc;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-top: 1rem;
        }
        .demo-accounts p {
            margin-bottom: 0.25rem;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="card auth-card">
        <div class="auth-header">
            <i class="fas fa-building fa-3x mb-3"></i>
            <h4 class="mb-0">Site Yönetim Sistemi</h4>
            <small>İstek ve Şikayet Takip Platformu</small>
        </div>
        <div class="auth-body">
            <!-- Tab Navigasyonu -->
            <ul class="nav nav-tabs justify-content-center" id="authTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-pane" type="button" role="tab">
                        <i class="fas fa-sign-in-alt me-2"></i>Giriş Yap
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-pane" type="button" role="tab">
                        <i class="fas fa-user-plus me-2"></i>Kayıt Ol
                    </button>
                </li>
            </ul>

            <!-- Tab İçerikleri -->
            <div class="tab-content" id="authTabsContent">
                <!-- GİRİŞ YAP -->
                <div class="tab-pane fade show active" id="login-pane" role="tabpanel">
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
                    
                    <form method="POST" action="/login">
                        <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                        
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="login_email" name="email" placeholder="E-posta" required>
                            <label for="login_email"><i class="fas fa-envelope me-2"></i>E-posta</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="login_password" name="password" placeholder="Şifre" required>
                            <label for="login_password"><i class="fas fa-lock me-2"></i>Şifre</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Giriş Yap
                        </button>
                    </form>
                </div>

                <!-- KAYIT OL -->
                <div class="tab-pane fade" id="register-pane" role="tabpanel">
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
                                   placeholder="Adınız ve Soyadınız" required
                                   value="<?= htmlspecialchars($old['full_name'] ?? '') ?>">
                            <label for="full_name"><i class="fas fa-user me-2"></i>Ad Soyad</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="reg_email" name="email" 
                                   placeholder="E-posta" required
                                   value="<?= htmlspecialchars($old['email'] ?? '') ?>">
                            <label for="reg_email"><i class="fas fa-envelope me-2"></i>E-posta</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   placeholder="Telefon" required
                                   value="<?= htmlspecialchars($old['phone'] ?? '') ?>"
                                   pattern="^[0-9\s\-\+\(\)]*$">
                            <label for="phone"><i class="fas fa-phone me-2"></i>Telefon</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <select class="form-select" id="role" name="role" required>
                                <option value="">-- Rol Seçiniz --</option>
                                <option value="resident" <?= ($old['role'] ?? '') === 'resident' ? 'selected' : '' ?>>Site Sakini</option>
                                <option value="personel" <?= ($old['role'] ?? '') === 'personel' ? 'selected' : '' ?>>Personel</option>
                            </select>
                            <label for="role"><i class="fas fa-id-badge me-2"></i>Rol</label>
                        </div>
                        
                        <div id="occupancy-fields" style="display: none;">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select" id="occupancy_type" name="occupancy_type">
                                            <option value="">-- Seçiniz --</option>
                                            <option value="owner" <?= ($old['occupancy_type'] ?? '') === 'owner' ? 'selected' : '' ?>>Ev Sahibi</option>
                                            <option value="tenant" <?= ($old['occupancy_type'] ?? '') === 'tenant' ? 'selected' : '' ?>>Kiracı</option>
                                        </select>
                                        <label for="occupancy_type"><i class="fas fa-home me-2"></i>Oturma Durumu</label>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="block_id" name="block_id" 
                                               placeholder="Blok No" min="1"
                                               value="<?= htmlspecialchars($old['block_id'] ?? '') ?>">
                                        <label for="block_id"><i class="fas fa-building me-2"></i>Blok No</label>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" id="apartment_number" name="apartment_number" 
                                               placeholder="Daire No" min="1"
                                               value="<?= htmlspecialchars($old['apartment_number'] ?? '') ?>">
                                        <label for="apartment_number"><i class="fas fa-door-open me-2"></i>Daire No</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-floating mb-2">
                            <input type="password" class="form-control" id="reg_password" name="password" 
                                   placeholder="Şifre" required onkeyup="checkPasswordStrength()">
                            <label for="reg_password"><i class="fas fa-lock me-2"></i>Şifre</label>
                        </div>
                        
                        <div id="password-requirements" class="password-requirements mb-3" style="display: none;">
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
                        
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                                   placeholder="Şifre Tekrar" required>
                            <label for="password_confirm"><i class="fas fa-lock me-2"></i>Şifre Tekrar</label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label small" for="terms">
                                <a href="#" onclick="event.preventDefault()">Hizmet Şartlarını</a> ve 
                                <a href="#" onclick="event.preventDefault()">Gizlilik Politikasını</a> kabul ediyorum
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 py-2" id="submitBtn">
                            <i class="fas fa-user-plus me-2"></i>Kayıt Ol
                        </button>
                    </form>
                    
                    <div class="text-center text-muted small mt-3">
                        <i class="fas fa-info-circle me-1"></i>Kaydınız admin onayından sonra aktif olacaktır.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // URL'de register parametresi varsa kayıt tabını aç
        if (window.location.search.includes('register') || window.location.hash === '#register') {
            document.getElementById('register-tab').click();
        }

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
            const password = document.getElementById('reg_password').value;
            const requirements = document.getElementById('password-requirements');
            
            if (password.length > 0) {
                requirements.style.display = 'block';
            } else {
                requirements.style.display = 'none';
            }
            
            const hasLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            updateRequirement('req-length', hasLength);
            updateRequirement('req-upper', hasUpper);
            updateRequirement('req-lower', hasLower);
            updateRequirement('req-number', hasNumber);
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
            const password = document.getElementById('reg_password').value;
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
