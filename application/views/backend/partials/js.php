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

<!-- JavaScript untuk menangani UI Notifikasi -->
<script>
$(document).ready(function() {
    // Fungsi untuk format waktu relatif (contoh: "5 menit lalu")
    function timeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const seconds = Math.floor((now - date) / 1000);
        if (seconds < 60) return 'Baru saja';
        const minutes = Math.floor(seconds / 60);
        if (minutes < 60) return minutes + ' menit lalu';
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return hours + ' jam lalu';
        const days = Math.floor(hours / 24);
        return days + ' hari lalu';
    }

    // Fungsi untuk mendapatkan ikon berdasarkan tipe
    function getNotifIcon(type) {
        switch(type) {
            case 'transaction': return 'icon-cart text-success'; // Sesuaikan dengan icon font Anda
            case 'approval': return 'icon-check text-warning';
            case 'meeting': return 'icon-calendar text-primary';
            default: return 'icon-bell text-secondary';
        }
    }

    // Fetch notifikasi saat dropdown dibuka atau saat page load
    function fetchNotifications() {
        $.ajax({
            url: '<?= site_url('notification/get_list') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if(response && response.status === 'success') {
                    let html = '';
                    let count = response.unread_count || 0;

                    let $badge = $('#notif-count-badge');
                    if(count > 0) {
                        $badge.text(count).show();
                    } else {
                        $badge.hide();
                    }
                    console.log(response);
                    

                    if(response.data && response.data.length > 0) {
                        $.each(response.data, function(i, notif) {
                            let unreadClass = notif.is_read == 0 ? 'bg-light' : '';
                            let titleWeight = notif.is_read == 0 ? 'font-weight-bold' : '';
                            let dotIndicator = notif.is_read == 0 ? '<span class="badge badge-dot badge-danger mr-2"></span>' : '';

                            html += `
                                <a href="<?= site_url('${notif.url}') ?>" class="dropdown-item preview-item ${unreadClass}" style="border-left: 3px solid ${notif.is_read == 0 ? '#007bff' : 'transparent'};">
                                    <div class="preview-item-content d-flex align-items-start">
                                        <div class="preview-icon flex-shrink-0 mr-3">
                                            <i class="${getNotifIcon(notif.type)} icon-lg"></i>
                                        </div>
                                        <div class="preview-subject">
                                            <div class="d-flex justify-content-between">
                                                <h6 class="preview-subject font-weight-normal ${titleWeight} mb-1" style="font-size: 14px;">
                                                    ${dotIndicator}${notif.title}
                                                </h6>
                                            </div>
                                            <p class="text-muted mb-1" style="font-size: 12px; white-space: normal; line-height: 1.4;">
                                                ${notif.message}
                                            </p>
                                            <small class="text-muted" style="font-size: 11px;">${timeAgo(notif.created_at)}</small>
                                        </div>
                                    </div>
                                </a>
                            `;
                        });
                    } else {
                        html = '<div class="dropdown-item preview-item text-center text-muted py-3">Tidak ada notifikasi</div>';
                    }

                    $('#notification-list-container').html(html);
                } else {
                    $('#notification-list-container').html('<div class="dropdown-item preview-item text-center text-muted py-3">Belum ada notifikasi</div>');
                    $('#notif-count-badge').hide();
                }
            },
            error: function(xhr, status, error) {
                console.log('Notification AJAX error:', status, error);
                $('#notification-list-container').html('<div class="dropdown-item preview-item text-center text-muted py-3">Gagal memuat notifikasi</div>');
                $('#notif-count-badge').hide();
            }
        });
    }

    // Load saat pertama kali halaman dibuka
    fetchNotifications();

    // Reload saat dropdown diklik (opsional, agar data selalu fresh)
    $('#notificationDropdown').on('click', function() {
        fetchNotifications();
    });

    // Aksi Tandai Semua Dibaca
    $('#mark-all-read-btn').on('click', function(e) {
        e.preventDefault();
        $.post('<?= site_url('notification/mark_all_read') ?>', function(response) {
            if(response && response.status === 'success') {
                fetchNotifications();
            }
        }, 'json');
    });
});
</script>
</body>

</html>