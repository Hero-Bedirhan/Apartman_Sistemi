<?php
$pageTitle = 'Hata';
ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="mb-4">
                <i class="fas fa-exclamation-triangle text-danger" style="font-size: 5rem;"></i>
            </div>
            <h1 class="display-4">Hata!</h1>
            <p class="lead text-muted"><?= $message ?? 'Bir hata oluştu.' ?></p>
            <a href="javascript:history.back()" class="btn btn-primary mt-3">
                <i class="fas fa-arrow-left me-2"></i>Geri Dön
            </a>
            <a href="/" class="btn btn-outline-secondary mt-3">
                <i class="fas fa-home me-2"></i>Ana Sayfa
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
