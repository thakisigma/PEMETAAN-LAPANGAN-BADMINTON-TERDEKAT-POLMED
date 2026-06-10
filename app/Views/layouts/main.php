<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIG Badminton Polmed') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css"/>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="<?= base_url('/') ?>" class="nav-brand">
            <span class="brand-icon">🏸</span>
            <span class="brand-text">Badminton<strong>Polmed</strong></span>
        </a>
        <ul class="nav-links">
            <li><a href="#beranda" class="nav-link" data-section="beranda">Beranda</a></li>
            <li><a href="#peta" class="nav-link" data-section="peta">Peta</a></li>
            <li><a href="#rekomendasi" class="nav-link" data-section="rekomendasi">Rekomendasi</a></li>
        </ul>
        <a href="#peta" class="btn-nav nav-link" data-section="peta">Cari Lapangan</a>
    </div>
</nav>

<main><?= $content ?></main>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-brand"><span class="brand-icon">🏸</span><span>BadmintonPolmed</span></div>
        <p class="footer-desc">Sistem Informasi Geografis Pemetaan Lapangan Badminton Terdekat dari Politeknik Negeri Medan</p>
        <p class="footer-copy">© <?= date('Y') ?> BadmintonPolmed.</p>
    </div>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.min.js"></script>
<script src="<?= base_url('js/main.js') ?>"></script>
<script src="<?= base_url('js/map.js') ?>"></script>
</body>
</html>