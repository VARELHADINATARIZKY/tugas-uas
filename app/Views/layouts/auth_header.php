<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /login');
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pelaporan Kegiatan</title>
    <link href="/assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <span class="navbar-brand">PELAPORAN</span>
    <a href="/logout" class="text-white">Logout</a>
</nav>

<div class="container mt-4">
