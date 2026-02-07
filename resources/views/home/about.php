<?php $pageTitle = 'AnyPlace | Nosotros'; ?>
<?php require dirname(__DIR__) . '/layout/header.php'; ?>

<section class="container py-5" style="max-width: 750px;">
    <h2 class="text-center fw-bold mb-4">Servicios principales</h2>
    <div class="accordion accordion-anyplace" id="servicesAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#s1" aria-expanded="true">Reservas de mesas</button>
            </h2>
            <div id="s1" class="accordion-collapse collapse show" data-bs-parent="#servicesAccordion">
                <div class="accordion-body text-center">
                    <img src="<?= asset('assets/acordeon/1.jpg') ?>" alt="Reservas" class="img-fluid mb-3 rounded" style="max-height: 200px; object-fit: cover;" />
                    <p>Permite a los usuarios reservar mesas para eventos y restaurantes de manera rápida. Puedes seleccionar fechas, horarios y número de personas, todo desde la misma app.</p>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s2">Gestión de eventos</button>
            </h2>
            <div id="s2" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                <div class="accordion-body text-center">
                    <img src="<?= asset('assets/acordeon/2.jpg') ?>" alt="Eventos" class="img-fluid mb-3 rounded" style="max-height: 200px; object-fit: cover;" />
                    <p>Los administradores pueden crear, editar y gestionar eventos desde una interfaz centralizada. Control de disponibilidad, asignación de mesas y seguimiento de asistentes.</p>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s3">Exploración de locales</button>
            </h2>
            <div id="s3" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                <div class="accordion-body text-center">
                    <img src="<?= asset('assets/acordeon/3.jpg') ?>" alt="Locales" class="img-fluid mb-3 rounded" style="max-height: 200px; object-fit: cover;" />
                    <p>Explora distintos restaurantes y espacios disponibles. Visualiza fotos, menús y precios antes de reservar.</p>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s4">Personalización de reservas</button>
            </h2>
            <div id="s4" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                <div class="accordion-body text-center">
                    <img src="<?= asset('assets/acordeon/4.jpg') ?>" alt="Personalización" class="img-fluid mb-3 rounded" style="max-height: 200px; object-fit: cover;" />
                    <p>Personaliza detalles de la reserva según el tipo de evento. Notas especiales, requerimientos de decoración o menús específicos.</p>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5">Notificaciones y recordatorios</button>
            </h2>
            <div id="s5" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                <div class="accordion-body text-center">
                    <img src="<?= asset('assets/acordeon/5.jpg') ?>" alt="Notificaciones" class="img-fluid mb-3 rounded" style="max-height: 200px; object-fit: cover;" />
                    <p>Recibe alertas y recordatorios sobre reservas programadas. Mantén a los invitados informados de cambios o cancelaciones.</p>
                </div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s6">Gestión de usuarios</button>
            </h2>
            <div id="s6" class="accordion-collapse collapse" data-bs-parent="#servicesAccordion">
                <div class="accordion-body text-center">
                    <img src="<?= asset('assets/acordeon/6.jpg') ?>" alt="Usuarios" class="img-fluid mb-3 rounded" style="max-height: 200px; object-fit: cover;" />
                    <p>Administra usuarios y permisos para diferenciar roles entre clientes y administradores. Control de accesos y seguridad de la información.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require dirname(__DIR__) . '/layout/footer.php'; ?>
