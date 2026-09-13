<!-- plugins:js -->
<script src="<?= base_url('assets/backend/') ?>vendors/js/vendor.bundle.base.js"></script>
<!-- endinject -->
<!-- Plugin js for this page -->
<script src="<?= base_url('assets/backend/') ?>vendors/chart.js/Chart.min.js"></script>
<script src="<?= base_url('assets/backend/') ?>vendors/datatables.net/jquery.dataTables.js"></script>
<script src="<?= base_url('assets/backend/') ?>vendors/datatables.net-bs4/dataTables.bootstrap4.js"></script>
<!-- <script src="<?= base_url('assets/backend/') ?>js/dataTables.select.min.js"></script> -->

<!-- End plugin js for this page -->
<!-- inject:js -->
<script src="<?= base_url('assets/backend/') ?>js/off-canvas.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/hoverable-collapse.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/template.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/settings.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/todolist.js"></script>
<!-- endinject -->
<!-- Custom js for this page-->
<script src="<?= base_url('assets/backend/') ?>js/dashboard.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/Chart.roundedBarCharts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<!-- End custom js for this page-->

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.auto-height').forEach(function(el) {
        el.style.height = 'auto';
        el.style.height = el.scrollHeight + 'px';
    });
});
</script>
</body>

</html>