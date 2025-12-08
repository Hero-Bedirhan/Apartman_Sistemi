<?php
$pageTitle = 'Bildirimlerim';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-bell me-2"></i>Bildirimlerim</h4>
    <?php if (!empty($notifications)): ?>
    <form method="POST" action="/resident/notifications/mark-all-read">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <button type="submit" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-check-double me-1"></i>Tümünü Okundu İşaretle
        </button>
    </form>
    <?php endif; ?>
</div>

<?php if (empty($notifications)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>Henüz bildiriminiz bulunmuyor.
</div>
<?php else: ?>
<div class="list-group">
    <?php foreach ($notifications as $notification): ?>
    <a href="<?= $notification['link'] ?? '#' ?>" class="list-group-item list-group-item-action <?= (!empty($notification['is_read'])) ? '' : 'list-group-item-light border-primary border-start border-3' ?>">
        <div class="d-flex w-100 justify-content-between align-items-start">
            <div class="d-flex align-items-start">
                <?php
                $iconClass = 'fa-bell';
                $iconColor = 'text-primary';
                switch ($notification['type'] ?? 'default') {
                    case 'ticket_response':
                        $iconClass = 'fa-reply';
                        $iconColor = 'text-success';
                        break;
                    case 'ticket_status':
                        $iconClass = 'fa-exchange-alt';
                        $iconColor = 'text-info';
                        break;
                    case 'announcement':
                        $iconClass = 'fa-bullhorn';
                        $iconColor = 'text-warning';
                        break;
                    case 'system':
                        $iconClass = 'fa-cog';
                        $iconColor = 'text-secondary';
                        break;
                }
                ?>
                <div class="me-3">
                    <i class="fas <?= $iconClass ?> <?= $iconColor ?> fa-lg"></i>
                </div>
                <div>
                    <h6 class="mb-1 <?= (!empty($notification['is_read'])) ? '' : 'fw-bold' ?>">
                        <?= htmlspecialchars($notification['title'] ?? 'Bildirim') ?>
                    </h6>
                    <p class="mb-1 text-muted small"><?= htmlspecialchars($notification['message'] ?? '') ?></p>
                </div>
            </div>
            <div class="text-end">
                <small class="text-muted"><?= date('d.m.Y H:i', strtotime($notification['created_at'] ?? date('Y-m-d H:i:s'))) ?></small>
                <?php if (empty($notification['is_read'])): ?>
                <span class="badge bg-primary ms-2">Yeni</span>
                <?php endif; ?>
            </div>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
        <li class="page-item <?= $pagination['current_page'] == $i ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
