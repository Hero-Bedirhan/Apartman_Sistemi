<?php 
$pageTitle = 'Kullanıcılar';
ob_start(); 
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2"></i>Kullanıcı Yönetimi</span>
        <div>
            <select class="form-select form-select-sm d-inline-block w-auto me-2" onchange="location.href='/admin/users?role='+this.value">
                <option value="">Tüm Roller</option>
                <option value="admin" <?= ($selectedRole ?? '') === 'admin' ? 'selected' : '' ?>>Yönetici</option>
                <option value="personel" <?= ($selectedRole ?? '') === 'personel' ? 'selected' : '' ?>>Personel</option>
                <option value="resident" <?= ($selectedRole ?? '') === 'resident' ? 'selected' : '' ?>>Site Sakini</option>
            </select>
            <a href="/admin/users/create" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i>Yeni Kullanıcı
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ad Soyad</th>
                        <th>E-posta</th>
                        <th>Telefon</th>
                        <th>Rol</th>
                        <th>Durum</th>
                        <th>Son Giriş</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user->id ?></td>
                        <td>
                            <strong><?= htmlspecialchars($user->full_name) ?></strong>
                        </td>
                        <td><?= htmlspecialchars($user->email) ?></td>
                        <td><?= htmlspecialchars($user->phone ?? '-') ?></td>
                        <td>
                            <?php 
                            $roleColors = ['admin' => 'primary', 'staff' => 'info', 'resident' => 'success'];
                            ?>
                            <span class="badge bg-<?= $roleColors[$user->role] ?? 'secondary' ?>"><?= $user->getRoleName() ?></span>
                        </td>
                        <td>
                            <?php if ($user->is_active): ?>
                            <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                            <span class="badge bg-danger">Pasif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= $user->last_login_at ? date('d.m.Y H:i', strtotime($user->last_login_at)) : '-' ?>
                        </td>
                        <td>
                            <a href="/admin/users/<?= $user->id ?>/edit" class="btn btn-sm btn-outline-primary" title="Düzenle">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>
