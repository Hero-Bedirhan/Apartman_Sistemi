<?php
$pageTitle = 'Genel Talepler';
ob_start();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-globe me-2"></i>Genel Talepler</h4>
    <a href="/resident/tickets/create" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Yeni Talep
    </a>
</div>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-filter me-2"></i>Filtrele
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <select name="category_id" class="form-select">
                    <option value="">Tüm Kategoriler</option>
                    <?php foreach ($categories ?? [] as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= ($filters['category_id'] ?? '') == $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Tüm Durumlar</option>
                    <option value="open" <?= ($filters['status'] ?? '') == 'open' ? 'selected' : '' ?>>Açık</option>
                    <option value="in_progress" <?= ($filters['status'] ?? '') == 'in_progress' ? 'selected' : '' ?>>İşlemde</option>
                    <option value="closed" <?= ($filters['status'] ?? '') == 'closed' ? 'selected' : '' ?>>Kapalı</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i>Filtrele
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (empty($tickets)): ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle me-2"></i>Genel talep bulunmuyor.
</div>
<?php else: ?>
<div class="row">
    <?php foreach ($tickets as $ticket): ?>
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="badge bg-secondary">#<?= $ticket['id'] ?></span>
                <span class="badge 
                    <?php
                    switch ($ticket['status']) {
                        case 'open':
                            echo 'bg-warning text-dark';
                            break;
                        case 'in_progress':
                            echo 'bg-info';
                            break;
                        case 'closed':
                            echo 'bg-success';
                            break;
                        default:
                            echo 'bg-secondary';
                    }
                    ?>">
                    <?php
                    switch ($ticket['status']) {
                        case 'open':
                            echo 'Açık';
                            break;
                        case 'in_progress':
                            echo 'İşlemde';
                            break;
                        case 'closed':
                            echo 'Kapalı';
                            break;
                        default:
                            echo $ticket['status'];
                    }
                    ?>
                </span>
            </div>
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($ticket['title']) ?></h5>
                <p class="card-text text-muted small">
                    <?= htmlspecialchars(mb_substr($ticket['description'], 0, 150)) ?>
                    <?= mb_strlen($ticket['description']) > 150 ? '...' : '' ?>
                </p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-folder me-1"></i><?= htmlspecialchars($ticket['category_name'] ?? 'Genel') ?>
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i><?= date('d.m.Y', strtotime($ticket['created_at'])) ?>
                    </small>
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="fas fa-building me-1"></i>
                        <?= htmlspecialchars($ticket['block_name'] ?? '') ?> Blok
                    </small>
                    <small class="text-muted">
                        <i class="fas fa-comments me-1"></i>
                        <?= $ticket['response_count'] ?? 0 ?> yanıt
                    </small>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= $pagination['current_page'] == 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $pagination['current_page'] - 1 ?>&<?= http_build_query(array_filter($filters ?? [])) ?>">
                <i class="fas fa-chevron-left"></i>
            </a>
        </li>
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
        <li class="page-item <?= $pagination['current_page'] == $i ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query(array_filter($filters ?? [])) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $pagination['current_page'] == $pagination['total_pages'] ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=<?= $pagination['current_page'] + 1 ?>&<?= http_build_query(array_filter($filters ?? [])) ?>">
                <i class="fas fa-chevron-right"></i>
            </a>
        </li>
    </ul>
</nav>
<?php endif; ?>
<?php endif; ?>

<?php 
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
?>