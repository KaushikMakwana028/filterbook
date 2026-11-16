<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
            </div><!-- /.adm-page-content -->
        </main><!-- /#main -->
    </div><!-- /.app -->

    <!-- ============================================================
         SCRIPTS
         ============================================================ -->
    <!-- Bootstrap Bundle JS -->
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

    <!-- jQuery -->
    <script src="<?= base_url('assets/front_end/js/jquery-3.3.1.min.js') ?>"></script>

    <!-- Select2 & SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Filter Book Unified Theme JS -->
    <script src="<?= base_url('assets/js/filterbook-theme.js') ?>?v=<?= time() ?>"></script>

    <!-- App / Legacy compatibility scripts -->
    <?php if (file_exists(FCPATH . 'assets/js/app.js')): ?>
        <script src="<?= base_url('assets/js/app.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/app.js') ?>"></script>
    <?php endif; ?>

</body>

</html>
