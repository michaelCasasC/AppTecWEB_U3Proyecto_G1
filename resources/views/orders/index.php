<?php $pageTitle = 'Mis pedidos | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <h3 class="mb-4 fw-bold"><i class="bi bi-basket me-2 text-primary"></i>Mis pedidos</h3>
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th><i class="bi bi-shop me-1"></i> Restaurante</th>
                        <th><i class="bi bi-currency-dollar me-1"></i> Total</th>
                        <th><i class="bi bi-flag me-1"></i> Estado</th>
                        <th><i class="bi bi-calendar me-1"></i> Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                        <?php
                        $statusClass = match($o['status'] ?? '') {
                            'entregado' => 'success',
                            'confirmado', 'en_preparacion' => 'info',
                            'cancelado' => 'danger',
                            default => 'secondary',
                        };
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= (int)$o['id'] ?></td>
                            <td><?= e($o['restaurant_name']) ?></td>
                            <td class="fw-semibold">$<?= number_format((float)$o['total'], 2) ?></td>
                            <td><span class="badge bg-<?= $statusClass ?>"><?= e($o['status']) ?></span></td>
                            <td class="text-muted small"><?= e($o['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="bi bi-basket display-4 text-muted"></i>
            <p class="text-muted mt-3">No tienes pedidos aún.</p>
            <a href="/restaurants" class="btn btn-primary"><i class="bi bi-shop me-1"></i> Ver restaurantes</a>
        </div>
    <?php endif; ?>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
