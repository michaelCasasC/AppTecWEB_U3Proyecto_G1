<?php $pageTitle = 'Nuevo pedido | ' . e($restaurant['name']); ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <h3 class="mb-4">Nuevo pedido — <?= e($restaurant['name']) ?></h3>
    <?php if (!empty($_SESSION['order_error'])): ?>
        <div class="alert alert-danger"><?= e($_SESSION['order_error']); unset($_SESSION['order_error']); ?></div>
    <?php endif; ?>
    <form method="post" action="/restaurants/<?= (int)$restaurant['id'] ?>/orders/store">
        <h6 class="fw-bold">Platos</h6>
        <div class="table-responsive mb-4">
            <table class="table">
                <thead><tr><th>Plato</th><th>Precio</th><th>Cantidad</th></tr></thead>
                <tbody>
                    <?php foreach ($dishes as $d): ?>
                        <tr>
                            <td><?= e($d['name']) ?></td>
                            <td>$<?= number_format((float)$d['price'], 2) ?></td>
                            <td><input type="number" name="items[<?= (int)$d['id'] ?>]" value="0" min="0" class="form-control form-control-sm" style="width: 80px;" /></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Reserva: nº personas (opcional)</label>
                <input type="number" name="reservation_people" class="form-control" min="0" value="0" />
            </div>
            <div class="col-md-4">
                <label class="form-label">Fecha reserva</label>
                <input type="date" name="reservation_date" class="form-control" />
            </div>
            <div class="col-md-4">
                <label class="form-label">Hora reserva</label>
                <input type="time" name="reservation_time" class="form-control" />
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Notas</label>
            <textarea class="form-control" name="notes" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Confirmar pedido</button>
        <a href="/restaurants/<?= (int)$restaurant['id'] ?>" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
