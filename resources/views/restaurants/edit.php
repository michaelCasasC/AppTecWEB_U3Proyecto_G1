<?php $pageTitle = 'Editar restaurante | AnyPlace'; ?>
<?php $r = $restaurant; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <h3 class="mb-4">Editar restaurante</h3>
    <?php if (!empty($_SESSION['restaurant_error'])): ?>
        <div class="alert alert-danger"><?= e($_SESSION['restaurant_error']); unset($_SESSION['restaurant_error']); ?></div>
    <?php endif; ?>
    <form method="post" action="/restaurants/update/<?= (int)$r['id'] ?>" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nombre *</label>
            <input type="text" class="form-control" name="name" value="<?= e($r['name']) ?>" required />
        </div>
        <div class="col-md-6">
            <label class="form-label">Tipo</label>
            <input type="text" class="form-control" name="type" value="<?= e($r['type'] ?? '') ?>" />
        </div>
        <div class="col-md-6">
            <label class="form-label">Ciudad *</label>
            <input type="text" class="form-control" name="city" value="<?= e($r['city']) ?>" required />
        </div>
        <div class="col-12">
            <label class="form-label">Dirección *</label>
            <input type="text" class="form-control" name="address" value="<?= e($r['address']) ?>" required />
        </div>
        <div class="col-md-6">
            <label class="form-label">Teléfono *</label>
            <input type="tel" class="form-control" name="phone" value="<?= e($r['phone']) ?>" required />
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="<?= e($r['email'] ?? '') ?>" />
        </div>
        <div class="col-md-6">
            <label class="form-label">Horario</label>
            <input type="text" class="form-control" name="hours" value="<?= e($r['hours'] ?? '') ?>" />
        </div>
        <div class="col-md-6">
            <label class="form-label">Capacidad</label>
            <input type="number" class="form-control" name="capacity" min="0" value="<?= (int)$r['capacity'] ?>" />
        </div>
        <div class="col-12">
            <label class="form-label">Imagen (URL)</label>
            <input type="url" class="form-control" name="image_url" value="<?= e($r['image_url'] ?? '') ?>" />
        </div>
        <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="description" rows="3"><?= e($r['description'] ?? '') ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select class="form-select" name="status">
                <option value="Activo" <?= ($r['status'] ?? '') === 'Activo' ? 'selected' : '' ?>>Activo</option>
                <option value="Pendiente" <?= ($r['status'] ?? '') === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="Inactivo" <?= ($r['status'] ?? '') === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="/restaurants/<?= (int)$r['id'] ?>" class="btn btn-secondary">Volver</a>
        </div>
    </form>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
