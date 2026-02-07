<?php $pageTitle = 'Añadir plato | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <h3 class="mb-4">Añadir plato — <?= e($restaurant['name']) ?></h3>
    <?php if (!empty($_SESSION['dish_error'])): ?>
        <div class="alert alert-danger"><?= e($_SESSION['dish_error']); unset($_SESSION['dish_error']); ?></div>
    <?php endif; ?>
    <form method="post" action="/restaurants/<?= (int)$restaurant['id'] ?>/dishes/store">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" class="form-control" name="name" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="description" rows="2"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio *</label>
            <input type="number" class="form-control" name="price" step="0.01" min="0" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen (URL)</label>
            <input type="url" class="form-control" name="image_url" />
        </div>
        <button type="submit" class="btn btn-primary">Guardar plato</button>
        <a href="/restaurants/<?= (int)$restaurant['id'] ?>/dishes" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
