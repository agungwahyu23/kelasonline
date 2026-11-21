<?php $this->load->view('backend/partials/head'); ?>
<?php $this->load->view('backend/partials/navbar'); ?>
<?php $this->load->view('backend/partials/sidebar'); ?>

<div class="content-wrapper">
    <div class="container-fluid">
        <h3>Generate Sertifikat</h3>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5>Upload Template Sertifikat (Opsional)</h5>
                <form action="<?= base_url('admin/certificate_controller/upload_template') ?>" method="POST" enctype="multipart/form-data">
                    <input type="file" name="template" required>
                    <button type="submit" class="btn btn-sm btn-success">Upload</button>
                </form>
            </div>
        </div>

        <form action="<?= base_url('admin/certificate_controller/generate_post') ?>" method="POST">
            <div class="form-group">
                <label>Pilih Siswa</label>
                <select name="user_id" id="student" class="form-control" required onchange="getClasses(this.value)">
                    <option value="">-- Pilih Siswa --</option>
                    <?php foreach($students as $s): ?>
                        <option value="<?= $s->id ?>"><?= $s->username ?? $s->email ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Pilih Kelas</label>
                <select name="class_id" id="classes" class="form-control" required>
                    <option value="">-- Pilih Siswa Dulu --</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Generate Sertifikat</button>
        </form>
    </div>
</div>

<script>
function getClasses(user_id) {
    if(user_id) {
        fetch('<?= base_url("admin/certificate_controller/get_student_classes/") ?>' + user_id)
        .then(res => res.json())
        .then(data => {
            let html = '<option value="">-- Pilih Kelas --</option>';
            data.forEach(c => html += `<option value="${c.id}">${c.title}</option>`);
            document.getElementById('classes').innerHTML = html;
        });
    }
}
</script>
