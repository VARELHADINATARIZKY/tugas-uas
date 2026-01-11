<h1 class="h3 mb-4 text-gray-800">Tambah Kegiatan</h1>

<div class="card shadow">
<div class="card-body">

<form method="POST" action="/admin/kegiatan/store">

<div class="form-group">
    <label>Judul Kegiatan</label>
    <input type="text" name="judul" class="form-control">
</div>

<div class="form-group">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control">
</div>

<div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="draft">Draft</option>
        <option value="berjalan">Berjalan</option>
        <option value="selesai">Selesai</option>
    </select>
</div>

<button class="btn btn-primary">
    <i class="fas fa-save"></i> Simpan
</button>

</form>

</div>
</div>