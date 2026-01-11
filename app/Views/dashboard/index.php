<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
if (!$user) {
    header('Location: /login');
    exit;
}
?>

<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<style>
/* ================= ULTRA PREMIUM DASHBOARD ================= */
body {
    background: radial-gradient(circle at top,#020617,#000);
}

/* HERO */
.dashboard-hero {
    position: relative;
    border-radius: 32px;
    padding: 56px;
    color: #fff;
    background:
        radial-gradient(circle at top right, rgba(99,102,241,.35), transparent 60%),
        radial-gradient(circle at bottom left, rgba(16,185,129,.35), transparent 60%),
        linear-gradient(135deg,#1e293b,#020617);
    box-shadow: 0 60px 140px rgba(0,0,0,.65);
    overflow: hidden;
    animation: heroReveal 1.2s cubic-bezier(.16,1,.3,1);
}

@keyframes heroReveal {
    from {opacity:0; transform:translateY(70px) scale(.94);}
    to {opacity:1; transform:none;}
}

.dashboard-hero::after {
    content:'';
    position:absolute;
    inset:0;
    background: linear-gradient(120deg,transparent,rgba(255,255,255,.18),transparent);
    animation: shine 4s infinite;
}

@keyframes shine {
    from {transform:translateX(-120%);}
    to {transform:translateX(120%);}
}

/* STAT CARDS */
.stat-card {
    border-radius: 28px;
    padding: 28px;
    background: rgba(255,255,255,.95);
    backdrop-filter: blur(20px);
    box-shadow: 0 35px 90px rgba(0,0,0,.4);
    transition: .5s cubic-bezier(.16,1,.3,1);
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-16px) scale(1.04);
    box-shadow: 0 70px 160px rgba(0,0,0,.65);
}

.icon-orb {
    width:78px;
    height:78px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    color:#fff;
    box-shadow: 0 25px 70px rgba(0,0,0,.6);
}

/* GLASS PANEL */
.glass-panel {
    border-radius: 30px;
    background: rgba(255,255,255,.95);
    backdrop-filter: blur(22px);
    box-shadow: 0 50px 120px rgba(0,0,0,.5);
    animation: fadeUp .9s ease both;
}

@keyframes fadeUp {
    from {opacity:0; transform:translateY(50px);}
    to {opacity:1; transform:none;}
}

/* BUTTON */
.action-btn {
    border-radius: 16px;
    padding: 16px;
    font-weight: 700;
    letter-spacing:.5px;
    transition:.35s;
}

.action-btn:hover {
    transform: translateY(-6px);
}

/* LOGOUT FLOAT */
.logout-float {
    position: fixed;
    bottom: 28px;
    right: 28px;
    background: linear-gradient(135deg,#ef4444,#b91c1c);
    color:#fff;
    padding: 16px 22px;
    border-radius: 18px;
    font-weight: 700;
    box-shadow: 0 30px 90px rgba(239,68,68,.6);
    transition:.4s cubic-bezier(.16,1,.3,1);
    z-index:999;
}

.logout-float:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 60px 140px rgba(239,68,68,.85);
    color:#fff;
    text-decoration:none;
}
</style>

<div class="container-fluid">

    <!-- HERO -->
    <div class="dashboard-hero mb-5">
        <h1 class="font-weight-bold mb-2">
            Halo, <?= htmlspecialchars($user['username']) ?> 👋
        </h1>
        <p class="mb-0 opacity-75">
            Login sebagai
            <span class="badge badge-light text-dark px-4 py-2 ml-2">
                <?= strtoupper($user['role']) ?>
            </span>
        </p>
    </div>

    <!-- STATS -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-orb bg-primary mr-3">📊</div>
                    <div>
                        <small class="text-muted">Total Kegiatan</small>
                        <h2 class="font-weight-bold mb-0">0</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-orb bg-success mr-3">✅</div>
                    <div>
                        <small class="text-muted">Disetujui</small>
                        <h2 class="font-weight-bold mb-0">0</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-orb bg-warning mr-3">⏳</div>
                    <div>
                        <small class="text-muted">Menunggu</small>
                        <h2 class="font-weight-bold mb-0">0</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <div class="icon-orb bg-danger mr-3">❌</div>
                    <div>
                        <small class="text-muted">Ditolak</small>
                        <h2 class="font-weight-bold mb-0">0</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="row mt-4">
        <div class="col-lg-8">
            <div class="glass-panel p-4">
                <h4 class="font-weight-bold mb-3">📌 Aktivitas Terbaru</h4>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Kegiatan Sosial disetujui</li>
                    <li class="list-group-item">Pengajuan Pendidikan baru</li>
                    <li class="list-group-item">Agenda Olahraga diverifikasi</li>
                </ul>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-panel p-4 text-center">
                <h4 class="font-weight-bold mb-4">⚡ Aksi Cepat</h4>

                <a href="/kegiatan/create" class="btn btn-primary btn-block action-btn mb-3">
                    ➕ Tambah Kegiatan
                </a>

                <?php if ($user['role'] === 'admin'): ?>
                    <a href="/admin/kegiatan" class="btn btn-dark btn-block action-btn">
                        🛠 Kelola Kegiatan
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- LOGOUT FLOAT BUTTON -->
<a href="/logout" class="logout-float">
    ⏻ Logout
</a>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>