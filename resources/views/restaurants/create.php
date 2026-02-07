<?php $pageTitle = 'Crear restaurante | AnyPlace'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="container py-4">
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-body p-4 p-md-5">
            <h3 class="mb-4 fw-bold"><i class="bi bi-shop me-2 text-warning"></i>Crear mi restaurante</h3>
            <?php if (!empty($_SESSION['restaurant_error'])): ?>
                <div class="alert alert-danger"><?= e($_SESSION['restaurant_error']); unset($_SESSION['restaurant_error']); ?></div>
            <?php endif; ?>
            <form method="post" action="/restaurants/store" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" class="form-control" name="name" required placeholder="Ej: La Parrilla" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipo (ej: Mariscos, Pizzería)</label>
                    <input type="text" class="form-control" name="type" placeholder="Ej: Comida típica" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Ciudad *</label>
                    <input type="text" class="form-control" name="city" required placeholder="Ej: Quito" />
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Dirección *</label>
                    <input type="text" class="form-control" name="address" required placeholder="Av. Principal 123" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Teléfono *</label>
                    <input type="tel" class="form-control" name="phone" required placeholder="0998887777" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contacto@restaurante.com" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Horario (ej: 11:00 - 23:00)</label>
                    <input type="text" class="form-control" name="hours" placeholder="11:00 - 23:00" />
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Capacidad (personas)</label>
                    <input type="number" class="form-control" name="capacity" min="0" value="0" />
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Imagen (URL)</label>
                    <input type="url" class="form-control" name="image_url" placeholder="https://..." />
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Descripción</label>
                    <textarea class="form-control" name="description" rows="3" placeholder="Describe tu restaurante..."></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Crear restaurante</button>
                    <a href="/restaurants" class="btn btn-secondary ms-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
