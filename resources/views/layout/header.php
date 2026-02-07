<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= e($pageTitle ?? 'AnyPlace') ?></title>
    <link rel="shortcut icon" href="<?= asset('assets/favicon/favicon.ico') ?>" type="image/x-icon" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-anyplace shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
            <i class="bi bi-building me-2 fs-4"></i>
            <span class="text-anyplace">AnyPlace</span><span class="text-white">App</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="mainNav">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/"><i class="bi bi-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/about"><i class="bi bi-info-circle me-1"></i> Nosotros</a></li>
                <?php if ($user ?? null): ?>
                    <?php if (($user['role'] ?? '') !== 'restaurante'): ?>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/restaurants"><i class="bi bi-shop me-1"></i> Restaurantes</a></li>
                    <?php endif; ?>
                    <?php if (($user['role'] ?? '') === 'restaurante'): ?>
                        <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/restaurants/my"><i class="bi bi-gear me-1"></i> Mi Restaurante</a></li>
                    <?php endif; ?>
                    <?php if (($user['role'] ?? '') !== 'restaurante'): ?>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/orders"><i class="bi bi-basket me-1"></i> Mis Pedidos</a></li>
                    <?php endif; ?>
                    <?php if (($user['role'] ?? '') === 'restaurante'): ?>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/admin"><i class="bi bi-speedometer2 me-1"></i> Panel</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center text-danger" href="/logout"><i class="bi bi-box-arrow-right me-1"></i> Salir</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/register"><i class="bi bi-person-plus me-1"></i> Registro</a></li>
                    <li class="nav-item"><a class="nav-link d-flex align-items-center" href="/login"><i class="bi bi-box-arrow-in-right me-1"></i> Entrar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="position-relative">
