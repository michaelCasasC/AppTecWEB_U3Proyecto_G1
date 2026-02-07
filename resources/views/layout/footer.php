</main>
<footer id="footer" class="footer-anyplace text-dark">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <h5 class="footer-brand mb-3">Danos feedback, <span>¿cómo podemos mejorar?</span></h5>
                <p class="text-muted small">Tus comentarios nos ayudan a mejorar AnyPlace.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="mb-1"><i class="bi bi-code-slash me-2 text-warning"></i><strong>Developed by</strong></p>
                <p class="mb-0 text-secondary">Michael · Jefferson · Noelia · Bruce · Lisseth</p>
            </div>
        </div>
        <hr class="my-4" />
        <div class="text-center">
            <p class="mb-0 small text-muted">AnyPlace — Reservas y pedidos. &copy; <?= date('Y') ?></p>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function() {
  var aside = document.getElementById('aside-spy');
  if (aside && typeof bootstrap !== 'undefined') {
    var main = document.querySelector('main[data-bs-spy="scroll"]');
    if (main) new bootstrap.ScrollSpy(main, { target: '#aside-spy', offset: 100 });
  }
})();
</script>
