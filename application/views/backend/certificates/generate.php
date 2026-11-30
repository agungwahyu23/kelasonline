<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Generate Sertifikat</h4>
        </div>
    </div>
</div>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form action="<?php echo base_url('admin/certificate_controller/generate_post'); ?>" method="POST">
                    
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                        <select class="form-control" id="user_id" name="user_id" required onchange="loadClasses(this.value)">
                            <option value="">-- Pilih Siswa --</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student->id; ?>">
                                    <?php echo ($student->name ? $student->name : $student->username) . ' (' . $student->email . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="class_id" class="form-label">Pilih Kelas <span class="text-danger">*</span></label>
                        <select class="form-control" id="class_id" name="class_id" required>
                            <option value="">-- Pilih Kelas --</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="template_id" class="form-label">Pilih Template</label>
                        <select class="form-control" id="template_id" name="template_id">
                            <option value="">-- Gunakan Template Default --</option>
                            <?php foreach ($templates as $tmpl): ?>
                                <option value="<?php echo $tmpl->id; ?>">
                                    <?php echo $tmpl->name . ($tmpl->is_default ? ' (Default)' : ''); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-file-pdf"></i> Preview & Generate Sertifikat
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function loadClasses(userId) {
    if (!userId) {
        document.getElementById('class_id').innerHTML = '<option value="">-- Pilih Kelas --</option>';
        return;
    }

    fetch('<?php echo base_url('admin/certificate_controller/get_student_classes/'); ?>' + userId)
        .then(response => response.json())
        .then(data => {
            let html = '<option value="">-- Pilih Kelas --</option>';
            data.forEach(function(cls) {
                html += '<option value="' + cls.class_id + '">' + cls.title + '</option>';
            });
            document.getElementById('class_id').innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading classes:', error);
        });
}
</script>
