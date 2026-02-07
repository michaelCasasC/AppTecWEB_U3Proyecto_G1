<?php $pageTitle = 'AnyPlace | Inicio'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<main class="position-relative" data-bs-spy="scroll" data-bs-target="#aside-spy" data-bs-offset="100" tabindex="0">
    <!-- Hero con cover -->
    <figure class="hero-cover m-0">
        <img src="<?= asset('assets/cover/home.png') ?>" alt="AnyPlace" />
        <div class="hero-overlay"></div>
        <figcaption class="hero-caption animate__animated animate__fadeInDown">
            <h1 class="display-3 fw-bold">Reservas</h1>
            <p class="lead">Planifica con nosotros</p>
        </figcaption>
    </figure>

    <!-- Aside navegación lateral -->
    <aside id="aside-spy" class="aside-spy d-none d-md-block">
        <nav class="nav flex-column">
            <a class="nav-link active" href="#carousel-section"><i class="bi bi-briefcase-fill me-1"></i> Servicios</a>
            <a class="nav-link" href="#restaurants-section"><i class="bi bi-basket2-fill me-1"></i> Restaurantes</a>
            <a class="nav-link" href="#footer"><i class="bi bi-envelope-fill me-1"></i> Contacto</a>
        </nav>
    </aside>

    <!-- Carousel Servicios -->
    <section id="carousel-section" class="container py-5" style="max-width: 600px; margin-left: auto;">
        <h2 class="text-center fw-bold mb-5">Servicios</h2>
        <div id="carouselServices" class="carousel slide carousel-services" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselServices" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#carouselServices" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#carouselServices" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner rounded-4 overflow-hidden shadow-sm">
                <div class="carousel-item active">
                    <img src="<?= asset('assets/carrusel/1.jpg') ?>" class="d-block w-100" alt="Reservas para eventos" />
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Reserva tu mesa para eventos</h5>
                        <p>Organiza tus celebraciones de manera fácil y rápida.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= asset('assets/carrusel/2.jpg') ?>" class="d-block w-100" alt="Restaurantes" />
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Descubre restaurantes</h5>
                        <p>Explora distintos locales y realiza reservas desde una sola app.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= asset('assets/carrusel/3.jpg') ?>" class="d-block w-100" alt="App" />
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Una app para todos</h5>
                        <p>Usuarios y administradores gestionan reservas de manera centralizada.</p>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselServices" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselServices" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    <!-- Restaurantes -->
    <section id="restaurants-section" class="container py-5">
        <h1 class="text-center fw-bold mb-5">Restaurantes</h1>
        <div class="row g-4">
            <?php foreach ($restaurants as $i => $r): ?>
                <div class="col-md-6 col-lg-4 animate__animated animate__fadeInUp" style="animation-delay: <?= $i * 0.1 ?>s;">
                    <a href="/restaurants/<?= (int)$r['id'] ?>" class="text-decoration-none text-dark">
                        <div class="card card-restaurant h-100 shadow-sm border-0">
                            <img src="<?= e($r['image_url'] ?: 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4') ?>" class="rest-img card-img-top" alt="<?= e($r['name']) ?>" />
                            <div class="card-body">
                                <h5 class="card-title mb-1"><?= e($r['name']) ?></h5>
                                <p class="text-muted small mb-2"><?= e($r['type']) ?> · <?= e($r['city']) ?></p>
                                <p class="card-text small text-muted"><?= e(mb_substr($r['description'] ?? '', 0, 90)) ?><?= mb_strlen($r['description'] ?? '') > 90 ? '...' : '' ?></p>
                                <span class="badge bg-primary badge-capacity"><?= (int)($r['capacity'] ?: 0) ?> pers.</span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if (empty($restaurants)): ?>
            <p class="text-center text-muted">Aún no hay restaurantes publicados.</p>
        <?php endif; ?>
    </section>

    <div id="footer"></div>
</main>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
