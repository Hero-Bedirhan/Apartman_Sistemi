<?php
/**
 * Pagination Component
 * Kullanım: <?php $this->data['pagination'] = $pagination; require __DIR__ . '/../components/pagination.php'; ?>
 */

if (isset($pagination) && $pagination['total_pages'] > 1):
    $currentPage = $pagination['current_page'];
    $totalPages = $pagination['total_pages'];
    $baseUrl = $pagination['base_url'] ?? '?';
?>
<nav aria-label="Sayfa navigasyonu">
    <ul class="pagination justify-content-center">
        <!-- İlk Sayfa -->
        <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $baseUrl ?>page=1" title="İlk sayfa">
                <i class="fas fa-angle-double-left"></i>
            </a>
        </li>
        
        <!-- Önceki -->
        <li class="page-item <?= $currentPage == 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $baseUrl ?>page=<?= $currentPage - 1 ?>">
                <i class="fas fa-angle-left"></i>
            </a>
        </li>
        
        <!-- Sayfa Numaraları -->
        <?php
        $start = max(1, $currentPage - 2);
        $end = min($totalPages, $currentPage + 2);
        
        if ($start > 1): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
        <?php endif;
        
        for ($i = $start; $i <= $end; $i++): ?>
        <li class="page-item <?= $currentPage == $i ? 'active' : '' ?>">
            <a class="page-link" href="<?= $baseUrl ?>page=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor;
        
        if ($end < $totalPages): ?>
        <li class="page-item disabled"><span class="page-link">...</span></li>
        <?php endif; ?>
        
        <!-- Sonraki -->
        <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $baseUrl ?>page=<?= $currentPage + 1 ?>">
                <i class="fas fa-angle-right"></i>
            </a>
        </li>
        
        <!-- Son Sayfa -->
        <li class="page-item <?= $currentPage == $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $baseUrl ?>page=<?= $totalPages ?>" title="Son sayfa">
                <i class="fas fa-angle-double-right"></i>
            </a>
        </li>
    </ul>
</nav>
<div class="text-center text-muted small">
    Sayfa <?= $currentPage ?> / <?= $totalPages ?> 
    (Toplam <?= $pagination['total_items'] ?? '?' ?> kayıt)
</div>
<?php endif; ?>
