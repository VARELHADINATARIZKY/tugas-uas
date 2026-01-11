<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Secure Login | Pelaporan Kegiatan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="/assets/css/sb-admin-2.min.css" rel="stylesheet">
<link href="/assets/css/custom-premium.css" rel="stylesheet">

<style>
* { font-family: 'Poppins', sans-serif; }

html, body {
    height: 100%;
    margin: 0;
    overflow: hidden;
}

/* ===== CINEMATIC BACKGROUND ===== */
.photo-bg {
    position: fixed;
    inset: 0;
    background:
        linear-gradient(120deg, rgba(0,0,0,.35), rgba(0,0,0,.75)),
        url('/assets/img/lance.jpg') center / cover no-repeat;
    transform: scale(1.15);
    animation: slowZoom 22s ease-in-out infinite alternate;
}

@keyframes slowZoom {
    from { transform: scale(1.15); }
    to   { transform: scale(1.25); }
}

/* ===== LIGHT FOG EFFECT ===== */
.photo-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(circle at 30% 20%, rgba(255,255,255,.08), transparent 45%),
        radial-gradient(circle at 70% 80%, rgba(78,115,223,.12), transparent 50%);
}

/* ===== CENTER WRAPPER ===== */
.login-wrapper {
    position: relative;
    z-index: 10;
    height: 100%;
    display: grid;
    place-items: center;
}

/* ===== GLASS CARD ===== */
.login-card {
    width: 420px;
    padding: 32px 28px;
    border-radius: 26px;
    background: rgba(255,255,255,.12);
    backdrop-filter: blur(30px) saturate(140%);
    box-shadow:
        0 45px 90px rgba(0,0,0,.65),
        inset 0 0 0 1px rgba(255,255,255,.2);
    animation: cardPop 1.2s cubic-bezier(.2,1,.3,1);
}

@keyframes cardPop {
    from { opacity: 0; transform: translateY(80px) scale(.9); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

/* ===== LOGO ===== */
.brand-core {
    width: 78px;
    height: 78px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    color: #fff;
    box-shadow:
        0 0 60px rgba(78,115,223,.9),
        0 0 120px rgba(28,200,138,.6);
    animation: pulse 3s infinite ease-in-out;
}

@keyframes pulse {
    50% { transform: scale(1.1); }
}

/* ===== TEXT ===== */
.login-title {
    color: #fff;
    font-weight: 700;
    letter-spacing: .5px;
}

.login-subtitle {
    color: #dbe2ff;
    font-size: 14px;
}

/* ===== INPUT ===== */
.form-control-user {
    background: rgba(255,255,255,.18);
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 14px;
    padding: 14px;
    color: #fff;
}

.form-control-user::placeholder {
    color: rgba(255,255,255,.75);
}

.form-control-user:focus {
    background: rgba(255,255,255,.28);
    border-color: #4e73df;
    box-shadow: 0 0 0 4px rgba(78,115,223,.35);
    color: #fff;
}

/* ===== BUTTON ===== */
.btn-login {
    margin-top: 10px;
    padding: 14px;
    border-radius: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    border: none;
    color: #fff;
    box-shadow: 0 12px 40px rgba(78,115,223,.7);
    position: relative;
    overflow: hidden;
}

.btn-login::after {
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.6),transparent);
    transform:translateX(-100%);
}

.btn-login:hover::after {
    animation: shine 1.3s;
}

@keyframes shine {
    to { transform: translateX(100%); }
}

.footer-text {
    color: rgba(255,255,255,.6);
    font-size: 12px;
    margin-top: 22px;
}
</style>
</head>

<body>

<div class="photo-bg"></div>

<div class="login-wrapper">
    <div class="login-card text-center">

        <div class="brand-core">🔐</div>
        <h4 class="login-title">Pelaporan Kegiatan</h4>
        <p class="login-subtitle">Secure Access Portal</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger small mt-3">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login" class="mt-4">
            <div class="form-group">
                <input type="text" name="username"
                       class="form-control form-control-user"
                       placeholder="Username" required>
            </div>

            <div class="form-group">
                <input type="password" name="password"
                       class="form-control form-control-user"
                       placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-login btn-block">
                AUTHENTICATE
            </button>
        </form>

        <div class="footer-text">
            © <?= date('Y') ?> Pelaporan Kegiatan
        </div>

    </div>
</div>

</body>
</html>