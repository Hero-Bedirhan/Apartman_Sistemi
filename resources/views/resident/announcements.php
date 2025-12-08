<?php
$pageTitle = 'Duyurular';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Site Duyuruları</h4>
</div>

<?php if (empty($announcements)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>Henüz duyuru bulunmuyor.
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($announcements as $announcement): ?>
    <div class="col-12 mb-4">
        <div class="card <?= !empty($announcement['is_important']) ? 'border-warning' : '' ?>">
            <div class="card-header d-flex justify-content-between align-items-center <?= !empty($announcement['is_important']) ? 'bg-warning bg-opacity-25' : '' ?>">
                <div>
                    <?php if (!empty($announcement['is_important'])): ?>
                    <span class="badge bg-warning text-dark me-2">
                        <i class="fas fa-star me-1"></i>Önemli
                    </span>
                    <?php endif; ?>
                    <strong><?= htmlspecialchars($announcement['title'] ?? 'Duyuru') ?></strong>
                </div>
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    <?= date('d.m.Y H:i', strtotime($announcement['created_at'] ?? date('Y-m-d H:i:s'))) ?>
                </small>
            </div>
            <div class="card-body">
                <div class="announcement-content">
                    <?= nl2br(htmlspecialchars($announcement['content'] ?? '')) ?>
                </div>
                <?php if (!empty($announcement['attachments'])): ?>
                <hr>
                <div class="attachments">
                    <small class="text-muted"><i class="fas fa-paperclip me-1"></i>Ekler:</small>
                    <?php foreach ($announcement['attachments'] as $attachment): ?>
                    <a href="<?= $attachment['url'] ?>" class="btn btn-sm btn-outline-secondary ms-2" target="_blank">
                        <i class="fas fa-download me-1"></i><?= htmlspecialchars($attachment['name']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-transparent">
                <small class="text-muted">
                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($announcement['author_name'] ?? 'Yönetim') ?>
                </small>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= $pagination['current_page'] == 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
        <li class="page-item <?= $pagination['current_page'] == $i ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $pagination['current_page'] == $pagination['total_pages'] ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
