<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION['user']; // AMAN karena hanya dipakai setelah login
$role = $user['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pelaporan Kegiatan</title>

    <!-- SB ADMIN 2 -->
    <link href="/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="/assets/css/custom-premium.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

<!-- SIDEBAR -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
        <div class="sidebar-brand-icon">
            <i class="fas fa-crown"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Pelaporan</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <?php if ($role === 'admin'): ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Admin</div>

        <li class="nav-item">
            <a class="nav-link" href="/kegiatan">
                <i class="fas fa-calendar-check"></i>
                <span>Kelola Kegiatan</span>
            </a>
        </li>
    <?php endif; ?>

    <?php if ($role === 'user'): ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Masyarakat</div>

        <li class="nav-item">
            <a class="nav-link" href="/kegiatan">
                <i class="fas fa-list"></i>
                <span>Daftar Kegiatan</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">
</ul>

<!-- CONTENT -->
<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<!-- TOPBAR -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                <span class="mr-2 text-gray-700 font-weight-bold">
                    <?= htmlspecialchars($user['username']) ?>
                </span>
                <i class="fas fa-user-circle fa-lg"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
                <span class="dropdown-item-text small text-gray-500">
                    Login sebagai: <b><?= ucfirst($role) ?></b>
                </span>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="/logout">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>