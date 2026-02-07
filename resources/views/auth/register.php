<?php $pageTitle = 'Registro | AnyPlace'; ?>
<?php $user = null; $old = $old ?? []; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle) ?></title>
    <link rel="shortcut icon" href="<?= asset('assets/favicon/favicon.ico') ?>" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet" />
    <style>
        .page-auth { background-image: url('<?= asset('assets/signup/fondo.jpg') ?>'); background-size: cover; background-position: center; }
    </style>
</head>
<body>
<div class="page-auth">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row register-card rounded-4 overflow-hidden shadow-lg bg-white">
                    <div class="col-lg-6 p-5">
                        <h2 class="text-center fw-bold mb-2">Crear cuenta</h2>
                        <p class="text-muted text-center mb-4">Únete a AnyPlace y gestiona tus reservas de manera fácil</p>
                        <?php if ($error ?? null): ?>
                            <div class="alert alert-danger"><?= e($error) ?></div>
                        <?php endif; ?>
                        <form method="post" action="/register">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Selecciona tu rol</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="role" id="rCliente" value="cliente" <?= (($old['role'] ?? 'cliente') === 'cliente') ? 'checked' : '' ?> />
                                        <label class="btn btn-outline-primary w-100 py-3" for="rCliente">
                                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                                            <span>Cliente</span>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="role" id="rRestaurante" value="restaurante" <?= (($old['role'] ?? '') === 'restaurante') ? 'checked' : '' ?> />
                                        <label class="btn btn-outline-primary w-100 py-3" for="rRestaurante">
                                            <i class="bi bi-shop fs-1 d-block mb-2"></i>
                                            <span>Restaurante</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre completo</label>
                                <input type="text" class="form-control" id="name" name="name" required value="<?= e($old['name'] ?? '') ?>" placeholder="Ingresa tu nombre completo" />
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required value="<?= e($old['email'] ?? '') ?>" placeholder="ejemplo@email.com" />
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="+593 999 999 999" />
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres" />
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmar contraseña</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required placeholder="Repite tu contraseña" />
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 my-3">Registrarse</button>
                        </form>
                        <p class="text-center mt-3 mb-0 text-muted">¿Ya tienes cuenta? <a href="/login" class="fw-semibold">Inicia sesión aquí</a></p>
                    </div>
                    <div class="col-lg-6 bg-light p-5 d-flex flex-column justify-content-center">
                        <p class="mb-4">Olvídate de las complicaciones. AnyPlace simplifica todo el proceso de gestión de reservas.</p>
                        <div class="row g-3">
                            <div class="col-12"><h5 class="fw-bold">Clientes</h5></div>
                            <div class="col-md-6">
                                <div class="bg-primary text-white p-4 rounded-3 text-center h-100">
                                    <i class="bi bi-clock fs-1 d-block mb-3"></i>
                                    <p class="mb-0 small">Consulta horarios y fechas disponibles.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-primary text-white p-4 rounded-3 text-center h-100">
                                    <i class="bi bi-calendar3 fs-1 d-block mb-3"></i>
                                    <p class="mb-0 small">Agenda una mesa para tu evento o reunión.</p>
                                </div>
                            </div>
                            <div class="col-12 mt-3"><h5 class="fw-bold">Restaurante</h5></div>
                            <div class="col-md-6">
                                <div class="bg-primary text-white p-4 rounded-3 text-center h-100">
                                    <i class="bi bi-shop-window fs-1 d-block mb-3"></i>
                                    <p class="mb-0 small">Gestiona mesas, horarios y disponibilidad.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-primary text-white p-4 rounded-3 text-center h-100">
                                    <i class="bi bi-clipboard2-check fs-1 d-block mb-3"></i>
                                    <p class="mb-0 small">Tu cuenta con permisos especiales.</p>
                                </div>
                            </div>
                            <div class="col-12 mt-3">
                                <img src="<?= asset('assets/signup/img1.jpg') ?>" alt="AnyPlace" class="img-fluid rounded-3 shadow-sm" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
