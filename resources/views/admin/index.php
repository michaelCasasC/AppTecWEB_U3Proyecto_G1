<?php $pageTitle = 'Panel | ' . e($restaurant['name'] ?? 'Mi negocio'); ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar-admin" id="sidebarAdmin">
        <div class="sidebar-brand">Mi negocio</div>
        <div class="sidebar-section">Dashboard</div>
        <a href="/admin" class="nav-link active"><i class="bi bi-speedometer2 me-2"></i>Panel</a>
        <div class="sidebar-section mt-3">Mi restaurante</div>
        <a href="/restaurants/<?= (int)($restaurant['id'] ?? 0) ?>" class="nav-link"><i class="bi bi-shop me-2"></i>Ver restaurante</a>
        <a href="/restaurants/edit/<?= (int)($restaurant['id'] ?? 0) ?>" class="nav-link"><i class="bi bi-pencil me-2"></i>Editar</a>
        <a href="/restaurants/<?= (int)($restaurant['id'] ?? 0) ?>/dishes" class="nav-link"><i class="bi bi-journal-text me-2"></i>Menú</a>
        <a href="/restaurants/<?= (int)($restaurant['id'] ?? 0) ?>/tables" class="nav-link"><i class="bi bi-grid-3x3-gap me-2"></i>Mesas</a>
        <a href="/restaurants/<?= (int)($restaurant['id'] ?? 0) ?>/orders" class="nav-link"><i class="bi bi-basket me-2"></i>Pedidos</a>
        <div class="mt-auto pt-4 px-3">
            <a href="/logout" class="btn btn-outline-light w-100"><i class="bi bi-box-arrow-left me-2"></i>Cerrar sesión</a>
        </div>
    </div>

    <!-- Main content -->
    <div class="main-with-sidebar flex-grow-1">
        <nav class="navbar navbar-expand-lg bg-white shadow-sm px-4">
            <button class="btn btn-outline-secondary d-lg-none me-2" type="button" id="sidebarToggle" aria-label="Menú">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0 fw-bold">Dashboard — <?= e($restaurant['name'] ?? 'Mi negocio') ?></h5>
            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="text-muted small d-none d-md-inline"><?= e($user['name'] ?? '') ?></span>
                <i class="bi bi-person-circle fs-4 text-secondary"></i>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <h4 class="mb-4 fw-bold">Resumen de mi negocio</h4>
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card">
                        <h3 class="mb-0"><?= (int)($stats['clients'] ?? 0) ?></h3>
                        <small class="text-muted">Clientes que han pedido</small>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card">
                        <h3 class="mb-0"><?= (int)($stats['todayOrders'] ?? 0) ?></h3>
                        <small class="text-muted">Pedidos / reservas hoy</small>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card">
                        <h3 class="mb-0">$<?= number_format((float)($stats['monthlyIncome'] ?? 0), 2) ?></h3>
                        <small class="text-muted">Ingresos del mes</small>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stats-card">
                        <a href="/restaurants/<?= (int)($restaurant['id'] ?? 0) ?>" class="text-decoration-none text-dark">
                            <h6 class="mb-0 text-primary">Ir al restaurante <i class="bi bi-arrow-right"></i></h6>
                            <small class="text-muted">Ver menú y gestión</small>
                        </a>
                    </div>
                </div>
            </div>

            <h5 class="mb-3 fw-bold">Pedidos recientes</h5>
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Cliente</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $o): ?>
                                <?php
                                $statusClass = match($o['status'] ?? '') {
                                    'entregado' => 'success',
                                    'confirmado', 'en_preparacion' => 'info',
                                    'cancelado' => 'danger',
                                    default => 'secondary',
                                };
                                ?>
                                <tr>
                                    <td class="fw-semibold"><?= (int)$o['id'] ?></td>
                                    <td><?= e($o['user_name'] ?? '—') ?></td>
                                    <td>$<?= number_format((float)$o['total'], 2) ?></td>
                                    <td><span class="badge bg-<?= $statusClass ?>"><?= e($o['status']) ?></span></td>
                                    <td class="text-muted small"><?= e($o['created_at']) ?></td>
                                    <td>
                                        <a href="/restaurants/<?= (int)$restaurant['id'] ?>/orders" class="btn btn-sm btn-outline-primary">Ver</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentOrders)): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-basket d-block display-6"></i>Aún no hay pedidos.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 pt-0">
                    <a href="/restaurants/<?= (int)$restaurant['id'] ?>/orders" class="btn btn-outline-primary">
                        <i class="bi bi-list-ul me-1"></i> Ver todos los pedidos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.getElementById('sidebarAdmin').classList.toggle('show');
});
</script>
<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
