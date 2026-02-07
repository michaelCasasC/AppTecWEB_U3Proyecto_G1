<?php $pageTitle = 'Mesas | ' . e($restaurant['name']); ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/restaurants">Restaurantes</a></li>
            <li class="breadcrumb-item"><a href="/restaurants/<?= (int)$restaurant['id'] ?>"><?= e($restaurant['name']) ?></a></li>
            <li class="breadcrumb-item active">Mesas</li>
        </ol>
    </nav>
    <h3 class="mb-4">Mesas — <?= e($restaurant['name']) ?></h3>
    <?php if (!empty($_SESSION['table_error'])): ?>
        <div class="alert alert-danger"><?= e($_SESSION['table_error']); unset($_SESSION['table_error']); ?></div>
    <?php endif; ?>
    <form method="post" action="/restaurants/<?= (int)$restaurant['id'] ?>/tables/store" class="row g-2 mb-4">
        <div class="col-auto">
            <input type="number" name="number" class="form-control" placeholder="Nº mesa" min="1" required />
        </div>
        <div class="col-auto">
            <input type="number" name="capacity" class="form-control" placeholder="Capacidad" min="1" value="4" />
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success">Añadir mesa</button>
        </div>
    </form>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($tables as $t): ?>
            <div class="border rounded p-3">
                <strong>Mesa <?= (int)$t['number'] ?></strong> — <?= (int)$t['capacity'] ?> pers.
                <span class="badge bg-<?= $t['state'] === 'Libre' ? 'success' : ($t['state'] === 'Reservada' ? 'warning text-dark' : 'secondary') ?>"><?= e($t['state']) ?></span>
                <form method="post" action="/tables/delete/<?= (int)$t['id'] ?>" class="d-inline" onsubmit="return confirm('¿Eliminar esta mesa?');">
                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Eliminar</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (empty($tables)): ?>
        <p class="text-muted">No hay mesas. Añade una arriba.</p>
    <?php endif; ?>
    <div class="mt-4">
        <a href="/restaurants/<?= (int)$restaurant['id'] ?>" class="btn btn-secondary">Volver al restaurante</a>
    </div>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
