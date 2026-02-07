<?php $pageTitle = 'Menú de ' . e($restaurant['name']) . ' | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/restaurants">Restaurantes</a></li>
            <li class="breadcrumb-item"><a href="/restaurants/<?= (int)$restaurant['id'] ?>"><?= e($restaurant['name']) ?></a></li>
            <li class="breadcrumb-item active">Menú</li>
        </ol>
    </nav>
    <h3 class="mb-4">Menú — <?= e($restaurant['name']) ?></h3>
    <?php if ($canEdit ?? false): ?>
        <a href="/restaurants/<?= (int)$restaurant['id'] ?>/dishes/create" class="btn btn-success mb-3"><i class="bi bi-plus-lg"></i> Añadir plato</a>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Plato</th><th>Descripción</th><th>Precio</th><?php if ($canEdit ?? false): ?><th></th><?php endif; ?></tr></thead>
            <tbody>
                <?php foreach ($dishes as $d): ?>
                    <tr>
                        <td><?= e($d['name']) ?></td>
                        <td><small class="text-muted"><?= e(mb_substr($d['description'] ?? '', 0, 60)) ?></small></td>
                        <td>$<?= number_format((float)$d['price'], 2) ?></td>
                        <?php if ($canEdit ?? false): ?>
                            <td>
                                <a href="/dishes/edit/<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <form method="post" action="/dishes/delete/<?= (int)$d['id'] ?>" class="d-inline" onsubmit="return confirm('¿Eliminar este plato?');">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (empty($dishes)): ?>
        <p class="text-muted">No hay platos en el menú.</p>
    <?php endif; ?>
    <a href="/restaurants/<?= (int)$restaurant['id'] ?>" class="btn btn-secondary">Volver al restaurante</a>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
