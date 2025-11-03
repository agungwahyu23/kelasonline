<script src="<?= base_url('assets/backend/') ?>vendors/js/vendor.bundle.base.js"></script>
<script src="<?= base_url('assets/backend/') ?>vendors/chart.js/Chart.min.js"></script>
<script src="<?= base_url('assets/backend/') ?>vendors/datatables.net/jquery.dataTables.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/off-canvas.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/hoverable-collapse.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/template.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/settings.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/todolist.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/dashboard.js"></script>
<script src="<?= base_url('assets/backend/') ?>js/Chart.roundedBarCharts.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on('click', '.materi-gambar', function() {
  var materiId = $(this).data('materi-id');
  $.getJSON('<?= base_url('video/get_materi_detail/') ?>' + materiId, function(res) {
    if (res) {
      $('#materiTitle').text(res.title);
      $('#materiDescription').html(res.description);
      $('#materiDetailModal').modal('show');
    }
  });
});
</script>
</body>
</html>