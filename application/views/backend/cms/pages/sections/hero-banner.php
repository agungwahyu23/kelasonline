<div class="form-group mb-2">
    <label>Badge Text</label>
    <input type="text" name="content[badge]" value="<?= $content['badge'] ?? '✨ Platform Pembelajaran Terpercaya' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Judul (Heading)</label>
    <input type="text" name="content[title]" value="<?= $content['title'] ?? 'Tingkatkan Skill dengan Kelas Online Profesional' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Sub-judul (Description)</label>
    <textarea name="content[description]" class="form-control form-control-sm" rows="3"><?= $content['description'] ?? 'Belajar dari instruktur berpengalaman dengan materi berkualitas. Pilih kelas terbaik dan tingkatkan skill untuk pengembangan karirmu!' ?></textarea>
</div>
<div class="form-group mb-2">
    <label>Button Text</label>
    <input type="text" name="content[button_text]" value="<?= $content['button_text'] ?? 'Lihat Kelas' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Button URL</label>
    <input type="text" name="content[button_link]" value="<?= $content['button_link'] ?? 'course' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Image Path (assets/...)</label>
    <input type="text" name="content[image]" value="<?= $content['image'] ?? 'assets/frontend/img/teaching.svg' ?>" class="form-control form-control-sm">
</div>
