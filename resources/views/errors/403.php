<?php
$pageTitle = 'Yetki Hatası';
ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="mb-4">
                <i class="fas fa-ban text-danger" style="font-size: 5rem;"></i>
            </div>
            <h1 class="display-1 fw-bold text-muted">403</h1>
            <h2>Erişim Engellendi</h2>
            <p class="lead text-muted">Bu sayfaya erişim yetkiniz bulunmamaktadır.</p>
            <a href="javascript:history.back()" class="btn btn-secondary mt-3">
                <i class="fas fa-arrow-left me-2"></i>Geri Dön
            </a>
            <a href="/" class="btn btn-primary mt-3">
                <i class="fas fa-home me-2"></i>Ana Sayfa
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
