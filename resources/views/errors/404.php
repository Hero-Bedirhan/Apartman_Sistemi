<?php
$pageTitle = 'Sayfa Bulunamadı';
ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="mb-4">
                <i class="fas fa-search text-warning" style="font-size: 5rem;"></i>
            </div>
            <h1 class="display-1 fw-bold text-muted">404</h1>
            <h2>Sayfa Bulunamadı</h2>
            <p class="lead text-muted">Aradığınız sayfa bulunamadı veya taşınmış olabilir.</p>
            <a href="/" class="btn btn-primary mt-3">
                <i class="fas fa-home me-2"></i>Ana Sayfaya Dön
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
