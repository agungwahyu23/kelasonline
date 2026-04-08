<h2><?= isset($menu) ? 'Edit' : 'Tambah' ?> Menu</h2>

<form method="post">
    <select name="parent_id" class="form-control">
        <option value="">No Parent</option>
        <?php foreach ($cms_menus as $cms_menu): ?>
            <option value="<?= $cms_menu->id ?>" <?= ($menu->parent_id ?? '') == $cms_menu->id ? 'selected' : '' ?>>
                <?= $cms_menu->name ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <input type="text" name="name" placeholder="Name" value="<?= $menu->name ?? '' ?>" class="form-control"><br>

    <input type="text" name="url" placeholder="URL" value="<?= $menu->url ?? '' ?>" class="form-control"><br>

    <input type="number" name="position" placeholder="Position" value="<?= $menu->position ?? '' ?>" class="form-control"><br>

    <button class="btn btn-success">Simpan</button>
</form>