<div class="form-group mb-2">
    <label>Judul (Heading)</label>
    <input type="text" name="content[title]" value="<?= $content['title'] ?? 'Kenapa harus belajar di Aksara Edu?' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Deskripsi</label>
    <textarea name="content[description]" class="form-control form-control-sm" rows="3"><?= $content['description'] ?? 'Kamu dapat menciptakan personal brand-mu, mendapatkan extra income, memberikan dampak positif, dan juga kesempatan untuk lebih berkembang!' ?></textarea>
</div>
<div class="form-group mb-2">
    <label>Button Text</label>
    <input type="text" name="content[button_text]" value="<?= $content['button_text'] ?? 'Jelajahi Kelas' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Button URL</label>
    <input type="text" name="content[button_link]" value="<?= $content['button_link'] ?? '#' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Image Path</label>
    <input type="text" name="content[image]" value="<?= $content['image'] ?? 'assets/frontend/img/gallery/about3.png' ?>" class="form-control form-control-sm">
</div>
