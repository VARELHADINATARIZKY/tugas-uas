<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Daftar Kegiatan</h1>

    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
        <a href="/kegiatan/tambah" class="btn btn-primary mb-3">
            + Tambah Kegiatan
        </a>
    <?php endif; ?>

    <div class="card shadow premium-card">
        <div class="card-body">
            <p>Belum ada data kegiatan.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>