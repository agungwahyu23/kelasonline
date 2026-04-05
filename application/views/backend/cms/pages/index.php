<h2>Pages</h2>
<a href="<?= site_url('cms/pages/create') ?>" class="btn btn-primary">Tambah</a>

<table class="table">
    <tr>
        <th>Title</th>
        <th>Slug</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($pages as $p): ?>
    <tr>
        <td><?= $p->title ?></td>
        <td><?= $p->slug ?></td>
        <td>
            <a href="<?= site_url('cms/pages/edit/'.$p->id) ?>">Edit</a>
            <a href="<?= site_url('cms/pages/delete/'.$p->id) ?>">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>