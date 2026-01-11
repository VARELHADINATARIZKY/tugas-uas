<?php require 'layouts/header.php'; ?>
<h2>Laporan Kegiatan</h2>
<table class="table table-bordered">
    <tr>
        <th>ID</th><th>Judul</th><th>Deskripsi</th><th>Tanggal</th>
    </tr>
    <?php foreach($kegiatan as $k): ?>
    <tr>
        <td><?= $k['id'] ?></td>
        <td><?= $k['judul'] ?></td>
        <td><?= $k['deskripsi'] ?></td>
        <td><?= $k['tanggal'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'layouts/footer.php'; ?>
