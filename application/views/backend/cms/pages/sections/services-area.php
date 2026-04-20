<div class="row">
    <?php for($i=1; $i<=3; $i++): ?>
    <div class="col-md-4 border-end">
        <h6>Service <?= $i ?></h6>
        <div class="form-group mb-2">
            <label>Icon Path</label>
            <input type="text" name="content[service_<?= $i ?>_icon]" value="<?= $content['service_'.$i.'_icon'] ?? 'assets/frontend/img/icon/icon'.$i.'.svg' ?>" class="form-control form-control-sm">
        </div>
        <div class="form-group mb-2">
            <label>Title</label>
            <input type="text" name="content[service_<?= $i ?>_title]" value="<?= $content['service_'.$i.'_title'] ?? ($i==1?'60+ Kelas Online':($i==2?'Tentor Ahli':'Akses Selamanya')) ?>" class="form-control form-control-sm">
        </div>
        <div class="form-group mb-2">
            <label>Description</label>
            <textarea name="content[service_<?= $i ?>_desc]" class="form-control form-control-sm" rows="2"><?= $content['service_'.$i.'_desc'] ?? ($i==1?'Lebih dari 60 kelas premium dengan harga terjangkau.':($i==2?'Ikuti kelas premium dengan bimbingan tentor ahli.':'Cukup sekali bayar dan dapatkan akses selamanya.')) ?></textarea>
        </div>
    </div>
    <?php endfor; ?>
</div>
