<?php
$pageTitle = 'Bildirimler';
ob_start();
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-bell me-2"></i>Bildirimler</span>
        <button class="btn btn-sm btn-outline-primary" onclick="markAllRead()">
            <i class="fas fa-check-double me-1"></i>Tümünü Okundu İşaretle
        </button>
    </div>
    <div class="card-body p-0">
        <?php if (empty($notifications)): ?>
        <div class="text-center py-5">
            <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
            <p class="text-muted">Henüz bildiriminiz yok</p>
        </div>
        <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($notifications as $notif): ?>
            <?php
            $data = (!empty($notif['data'])) ? json_decode($notif['data'], true) : [];
            $link = isset($data['ticket_id']) ? '/staff/tickets/' . $data['ticket_id'] : '#';
            ?>
            <a href="<?= $link ?>" class="list-group-item list-group-item-action <?= (!empty($notif['is_read'])) ? '' : 'bg-light' ?>">
                <div class="d-flex w-100 justify-content-between">
                    <div>
                        <?php if (empty($notif['is_read'])): ?>
                        <span class="badge bg-primary me-2">Yeni</span>
                        <?php endif; ?>
                        <strong><?= htmlspecialchars($notif['title'] ?? 'Bildirim') ?></strong>
                    </div>
                    <small class="text-muted"><?= date('d.m.Y H:i', strtotime($notif['created_at'] ?? date('Y-m-d H:i:s'))) ?></small>
                </div>
                <p class="mb-0 text-muted"><?= htmlspecialchars($notif['message'] ?? '') ?></p>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function markAllRead() {
    fetch('/staff/notifications/read', { method: 'POST' })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
