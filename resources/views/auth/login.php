<?php $pageTitle = 'Iniciar sesión | AnyPlace'; ?>
<?php $user = null; ?>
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
        .page-auth { background-image: url('<?= asset('assets/signup/fondo.jpg') ?>'); }
        .login-container { opacity: 0; transform: translateY(20px); transition: opacity 0.5s, transform 0.5s; }
        .login-container.loaded { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>
<div class="page-auth">
    <div class="container py-4">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-lg-10">
                <div class="row login-container rounded-4 overflow-hidden shadow-lg bg-white loaded">
                    <div class="col-lg-6 p-5">
                        <div class="text-center mb-4">
                            <h2 class="text-primary fw-bold">AnyPlace</h2>
                            <h5 class="mt-3">¡Bienvenido de vuelta!</h5>
                            <p class="text-muted">Inicia sesión para continuar</p>
                        </div>
                        <?php if ($error ?? null): ?>
                            <div class="alert alert-danger animate__animated animate__shakeX"><?= e($error) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($_SESSION['register_success'])): unset($_SESSION['register_success']); ?>
                            <div class="alert alert-success">Cuenta creada. Ya puedes iniciar sesión.</div>
                        <?php endif; ?>
                        <form method="post" action="/login">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="tucorreo@email.com" />
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••" />
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Iniciar sesión</button>
                        </form>
                        <p class="text-center mt-4 mb-0 text-muted">¿No tienes cuenta? <a href="/register" class="fw-semibold">Regístrate aquí</a></p>
                    </div>
                    <div class="col-lg-6 p-5 bg-primary text-white d-flex flex-column justify-content-center">
                        <h4 class="mb-4 fw-bold">Tu experiencia nos importa</h4>
                        <p class="mb-4" style="font-size: 1.05rem">Accede a todas las funcionalidades de AnyPlace y disfruta de una experiencia única en gestión de reservas.</p>
                        <div class="feature-card feature-card-large p-4 rounded-3 mb-3" style="min-height: 160px;">
                            <i class="bi bi-calendar-check feature-icon d-block mb-3" style="font-size: 3rem;"></i>
                            <h5 class="mb-2 feature-title">Reservas Inteligentes</h5>
                            <p class="mb-0 feature-text">Gestiona y consulta todas tus reservas desde un solo lugar.</p>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="feature-card p-3 rounded-3 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-clock-history feature-icon d-block mb-2"></i>
                                    <p class="mb-0 feature-text small">Historial completo</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-card p-3 rounded-3 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-bell-fill feature-icon d-block mb-2"></i>
                                    <p class="mb-0 feature-text small">Notificaciones</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-card p-3 rounded-3 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-star-fill feature-icon d-block mb-2"></i>
                                    <p class="mb-0 feature-text small">Favoritos</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="feature-card p-3 rounded-3 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                                    <i class="bi bi-shield-check feature-icon d-block mb-2"></i>
                                    <p class="mb-0 feature-text small">100% Seguro</p>
                                </div>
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
