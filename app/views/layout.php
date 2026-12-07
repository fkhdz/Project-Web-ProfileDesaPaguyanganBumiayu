<?php
$currentPage = input($_GET, 'p') ?: 'home';
$loggedIn = isset($_SESSION['officer']);
$adminArea = str_starts_with($currentPage, 'petugas-');
$nav = [
    ['Profil', url('home', [], 'profil'), ['home']],
    ['Wisata', url('wisata'), ['wisata', 'destinasi']],
    ['Kependudukan', url('kependudukan'), ['kependudukan']],
    ['Lapor Infrastruktur', url('laporan'), ['laporan', 'lapor']],
];
require_once __DIR__ . '/partials/components.php';
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Profil Desa Paguyangan, wisata sekitar Bumiayu, data kependudukan, dan laporan infrastruktur.">
    <title><?= e($title ?? 'Beranda') ?> · Desa Paguyangan</title>
    <link rel="stylesheet" href="assets/vendor/lenis-1.3.30.css">
    <link rel="stylesheet" href="assets/site.css?v=<?= filemtime(__DIR__ . '/../../public/assets/site.css') ?>">
    <script src="assets/vendor/lenis-1.3.30.min.js" defer></script>
    <script src="assets/vendor/motion-15.0.1.js" defer></script>
    <script src="assets/site.js?v=<?= filemtime(__DIR__ . '/../../public/assets/site.js') ?>" defer></script>
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten</a>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?= url() ?>">
            <span class="brand-mark" aria-hidden="true"><span></span></span>
            <span><strong>Desa Paguyangan</strong><small>BREBES, JAWA TENGAH</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-controls="navigasi" aria-expanded="false" hidden>Menu</button>
        <nav id="navigasi" class="primary-nav" aria-label="Navigasi utama">
            <?php foreach ($nav as [$label, $link, $pages]): ?>
                <?php $active = in_array($currentPage, $pages, true); ?>
                <a href="<?= e($link) ?>" data-section-link <?= $active ? 'aria-current="' . ($currentPage === 'home' ? 'location' : 'page') . '"' : '' ?>>
                    <?php if ($active): ?><span class="nav-indicator" aria-hidden="true"></span><?php endif; ?>
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
            <a class="nav-officer" href="<?= e(url($loggedIn ? 'petugas-penduduk' : 'masuk')) ?>" <?= $adminArea || $currentPage === 'masuk' ? 'aria-current="page"' : '' ?>><?= $loggedIn ? 'Area Petugas' : 'Masuk Petugas' ?></a>
        </nav>
    </div>
</header>
<?php if ($adminArea && $loggedIn): ?>
    <nav class="officer-nav" aria-label="Navigasi petugas">
        <div class="wrap officer-inner">
            <a class="button button-outline" href="<?= url('petugas-penduduk') ?>" <?= str_contains($currentPage, 'penduduk') ? 'aria-current="page"' : '' ?>>Kelola Penduduk</a>
            <a class="button button-outline" href="<?= url('petugas-laporan') ?>" <?= str_contains($currentPage, 'laporan') ? 'aria-current="page"' : '' ?>>Kelola Laporan</a>
            <form method="post" action="<?= url('keluar') ?>">
                <?= csrfField() ?>
                <button class="button button-outline" type="submit">Keluar</button>
            </form>
        </div>
    </nav>
<?php endif; ?>
<main id="konten" tabindex="-1">
    <?php if ($flash): ?>
        <div class="wrap"><p class="feedback feedback-<?= e($flash[0]) ?>" role="<?= $flash[0] === 'error' ? 'alert' : 'status' ?>"><?= e($flash[1]) ?></p></div>
    <?php endif; ?>
    <?php require __DIR__ . '/' . $view . '.php'; ?>
</main>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div><strong>Desa Paguyangan</strong><p>Kecamatan Paguyangan, Kabupaten Brebes<br>Jawa Tengah</p></div>
        <div><a href="<?= url('wisata') ?>">Wisata</a><a href="<?= url('kependudukan') ?>">Kependudukan</a><a href="<?= url('laporan') ?>">Lapor Infrastruktur</a></div>
        <div><p>Proyek Komputer Masyarakat<br>Universitas Negeri Semarang</p></div>
    </div>
</footer>
</body>
</html>
