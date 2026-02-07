<?php $pageTitle = 'Editar plato | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <h3 class="mb-4">Editar plato</h3>
    <?php if (!empty($_SESSION['dish_error'])): ?>
        <div class="alert alert-danger"><?= e($_SESSION['dish_error']); unset($_SESSION['dish_error']); ?></div>
    <?php endif; ?>
    <form method="post" action="/dishes/update/<?= (int)$dish['id'] ?>">
        <div class="mb-3">
            <label class="form-label">Nombre *</label>
            <input type="text" class="form-control" name="name" value="<?= e($dish['name']) ?>" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="description" rows="2"><?= e($dish['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Precio *</label>
            <input type="number" class="form-control" name="price" step="0.01" min="0" value="<?= e($dish['price']) ?>" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Imagen (URL)</label>
            <input type="url" class="form-control" name="image_url" value="<?= e($dish['image_url'] ?? '') ?>" />
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/restaurants/<?= (int)$dish['restaurant_id'] ?>/dishes" class="btn btn-secondary">Volver</a>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
