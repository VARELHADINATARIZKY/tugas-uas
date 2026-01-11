<?php require 'layouts/header.php'; ?>
<h2>Edit Kegiatan</h2>
<form method="post">
    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" value="<?= $kegiatan['judul'] ?>" required>
    </div>
    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control" required><?= $kegiatan['deskripsi'] ?></textarea>
    </div>
    <div class="form-group">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="<?= $kegiatan['tanggal'] ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
<?php require 'layouts/footer.php'; ?>
