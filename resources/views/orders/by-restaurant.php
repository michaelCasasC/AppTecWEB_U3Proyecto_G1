<?php $pageTitle = 'Pedidos | ' . e($restaurant['name']); ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <h3 class="mb-4">Pedidos recibidos — <?= e($restaurant['name']) ?></h3>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Fecha</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><?= (int)$o['id'] ?></td>
                        <td><?= e($o['user_name']) ?></td>
                        <td>$<?= number_format((float)$o['total'], 2) ?></td>
                        <td><span class="badge bg-secondary"><?= e($o['status']) ?></span></td>
                        <td><?= e($o['created_at']) ?></td>
                        <td>
                            <form method="post" action="/orders/<?= (int)$o['id'] ?>/status" class="d-inline">
                                <select name="status" class="form-select form-select-sm" style="width: auto; display: inline-block;" onchange="this.form.submit()">
                                    <option value="pendiente" <?= ($o['status'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                    <option value="confirmado" <?= ($o['status'] ?? '') === 'confirmado' ? 'selected' : '' ?>>Confirmado</option>
                                    <option value="en_preparacion" <?= ($o['status'] ?? '') === 'en_preparacion' ? 'selected' : '' ?>>En preparación</option>
                                    <option value="entregado" <?= ($o['status'] ?? '') === 'entregado' ? 'selected' : '' ?>>Entregado</option>
                                    <option value="cancelado" <?= ($o['status'] ?? '') === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (empty($orders)): ?>
        <p class="text-muted">No hay pedidos aún.</p>
    <?php endif; ?>
    <a href="/restaurants/<?= (int)$restaurant['id'] ?>" class="btn btn-secondary">Volver al restaurante</a>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
