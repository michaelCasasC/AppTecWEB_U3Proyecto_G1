<?php $pageTitle = 'Restaurantes | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="m-0 fw-bold">Restaurantes registrados</h3>
        <?php if ($user ?? null): ?>
            <a href="/restaurants" class="btn btn-outline-primary"><i class="bi bi-arrow-clockwise me-1"></i> Actualizar</a>
        <?php endif; ?>
    </div>
    <div class="row g-4">
        <?php foreach ($restaurants as $i => $r): ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <a href="/restaurants/<?= (int)$r['id'] ?>" class="text-decoration-none text-dark">
                    <div class="card card-restaurant h-100 shadow-sm border-0 animate__animated animate__fadeInUp" style="animation-delay: <?= $i * 0.05 ?>s;">
                        <img src="<?= e($r['image_url'] ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4') ?>" class="rest-img card-img-top" alt="<?= e($r['name']) ?>" />
                        <div class="card-body">
                            <h5 class="card-title mb-1"><?= e($r['name']) ?></h5>
                            <p class="text-muted small mb-2"><?= e($r['type']) ?> · <?= e($r['city']) ?></p>
                            <p class="card-text small text-muted mb-2"><?= e(mb_substr($r['description'] ?? '', 0, 70)) ?><?= mb_strlen($r['description'] ?? '') > 70 ? '...' : '' ?></p>
                            <span class="badge bg-primary badge-capacity"><i class="bi bi-people me-1"></i><?= (int)($r['capacity'] ?: 0) ?> pers.</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (empty($restaurants)): ?>
        <div class="text-center py-5">
            <i class="bi bi-shop display-4 text-muted"></i>
            <p class="text-muted mt-3">No hay restaurantes publicados.</p>
        </div>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
