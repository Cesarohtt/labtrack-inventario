<?php
/**
 * Pie de página común, modal de confirmación de borrado y scripts.
 */
defined('APP_INIT') || exit('Acceso denegado');
?>
    </div>
</main>

<footer class="border-top bg-body-tertiary py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-1 small text-body-secondary">
        <span>&copy; <?= e(date('Y')) ?> <?= e(config('app.name')) ?> &middot; <?= te('footer.text') ?></span>
        <span><i class="bi bi-code-slash me-1" aria-hidden="true"></i><?= te('footer.built') ?></span>
    </div>
</footer>

<!-- Modal de confirmación para eliminar (el borrado siempre es por POST + token CSRF) -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" action="eliminar.php">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="deleteId" value="">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="deleteModalLabel">
                    <i class="bi bi-exclamation-octagon text-danger me-2" aria-hidden="true"></i><?= te('delete.title') ?>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= te('common.close') ?>"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2"><?= te('delete.question') ?></p>
                <p class="fw-semibold fs-5 mb-3" id="deleteName"></p>
                <div class="alert alert-warning small d-flex mb-0" role="note">
                    <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                    <span><?= te('delete.warning') ?></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><?= te('common.cancel') ?></button>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-1" aria-hidden="true"></i><?= te('delete.confirm') ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="<?= e(CDN_BOOTSTRAP_JS) ?>" integrity="<?= e(CDN_BOOTSTRAP_JS_SRI) ?>" crossorigin="anonymous"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
