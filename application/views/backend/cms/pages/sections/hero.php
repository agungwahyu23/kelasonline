<div class="form-group mb-2">
    <label>Judul (Heading)</label>
    <input type="text" name="content[title]" value="<?= $content['title'] ?? '' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Sub-judul (Subheading)</label>
    <textarea name="content[description]" class="form-control form-control-sm"><?= $content['description'] ?? '' ?></textarea>
</div>
<div class="form-group mb-2">
    <label>Button Text</label>
    <input type="text" name="content[button_text]" value="<?= $content['button_text'] ?? '' ?>" class="form-control form-control-sm">
</div>
<div class="form-group mb-2">
    <label>Button URL</label>
    <input type="text" name="content[button_link]" value="<?= $content['button_link'] ?? '' ?>" class="form-control form-control-sm">
</div>
