<?php $pageTitle = e($restaurant['name']) . ' | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-6">
            <img src="<?= e($restaurant['image_url'] ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4') ?>" class="img-fluid rounded-4 shadow-sm mb-3 w-100" alt="<?= e($restaurant['name']) ?>" style="height: 320px; object-fit: cover;" />
            <p class="text-muted"><?= e($restaurant['description']) ?></p>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i><strong>Dirección:</strong> <?= e($restaurant['address']) ?></li>
                <li class="mb-2"><i class="bi bi-telephone-fill text-success me-2"></i><strong>Teléfono:</strong> <?= e($restaurant['phone']) ?></li>
                <li class="mb-2"><i class="bi bi-clock-fill text-primary me-2"></i><strong>Horario:</strong> <?= e($restaurant['hours'] ?? '-') ?></li>
                <li class="mb-2"><i class="bi bi-people-fill text-info me-2"></i><strong>Capacidad:</strong> <?= (int)$restaurant['capacity'] ?> personas</li>
            </ul>
            <h6 class="fw-bold mt-4 mb-2"><i class="bi bi-grid-3x3-gap me-2"></i>Mesas</h6>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <?php foreach ($tables as $t): ?>
                    <?php
                    $badgeClass = $t['state'] === 'Libre' ? 'bg-success' : ($t['state'] === 'Reservada' ? 'bg-warning text-dark' : 'bg-secondary');
                    ?>
                    <span class="badge <?= $badgeClass ?> py-2 px-3">Mesa <?= (int)$t['number'] ?> (<?= (int)$t['capacity'] ?> pers.) · <?= e($t['state']) ?></span>
                <?php endforeach; ?>
                <?php if (empty($tables)): ?>
                    <span class="text-muted small">Sin mesas registradas</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-6">
            <h6 class="fw-bold mb-3"><i class="bi bi-journal-text me-2"></i>Menú completo</h6>
            <div class="list-group list-group-flush mb-4">
                <?php foreach ($dishes as $d): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 border-bottom py-3">
                        <div>
                            <strong><?= e($d['name']) ?></strong>
                            <?php if (!empty($d['description'])): ?>
                                <br><small class="text-muted"><?= e($d['description']) ?></small>
                            <?php endif; ?>
                        </div>
                        <span class="fw-bold text-primary">$<?= number_format((float)$d['price'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($dishes)): ?>
                    <div class="list-group-item text-muted border-0">Sin platos en el menú</div>
                <?php endif; ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php if ($user ?? null): ?>
                    <a href="/restaurants/<?= (int)$restaurant['id'] ?>/orders/create" class="btn btn-success"><i class="bi bi-basket me-1"></i> Hacer pedido</a>
                <?php else: ?>
                    <a href="/login" class="btn btn-outline-primary"><i class="bi bi-box-arrow-in-right me-1"></i> Inicia sesión para pedir</a>
                <?php endif; ?>
                <?php if ($user && ($user['role'] ?? '') === 'restaurante' && (int)$restaurant['user_id'] === (int)$user['id']): ?>
                    <a href="/restaurants/edit/<?= (int)$restaurant['id'] ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i> Editar restaurante</a>
                    <a href="/restaurants/<?= (int)$restaurant['id'] ?>/dishes" class="btn btn-outline-secondary"><i class="bi bi-journal-text me-1"></i> Gestionar menú</a>
                    <a href="/restaurants/<?= (int)$restaurant['id'] ?>/tables" class="btn btn-outline-secondary"><i class="bi bi-grid-3x3-gap me-1"></i> Gestionar mesas</a>
                    <a href="/restaurants/<?= (int)$restaurant['id'] ?>/orders" class="btn btn-outline-info"><i class="bi bi-basket me-1"></i> Ver pedidos</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
