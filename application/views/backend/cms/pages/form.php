<h2><?= isset($page) ? 'Edit' : 'Tambah' ?> Page</h2>

<form method="post">
    <input type="text" name="title" placeholder="Judul"
        value="<?= $page->title ?? '' ?>" class="form-control"><br>

    <select name="status" class="form-control">
        <option value="draft">Draft</option>
        <option value="publish">Publish</option>
    </select><br>

    <button class="btn btn-success">Simpan</button>
</form>