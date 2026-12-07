<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="eyebrow">PROFIL & LAYANAN DIGITAL DESA</p>
            <h1><?= e($profile['name'] ?? 'Desa Paguyangan') ?></h1>
            <p class="hero-location"><?= e($profile['district'] ?? 'Kecamatan Paguyangan') ?> · <?= e($profile['regency'] ?? 'Kabupaten Brebes') ?></p>
            <p class="hero-description"><?= e($profile['intro'] ?? 'Informasi desa, wisata sekitar Bumiayu, dan layanan untuk warga.') ?></p>
            <div class="actions">
                <a class="button button-primary" href="<?= url('wisata') ?>">Jelajahi Wisata Desa</a>
                <a class="button button-outline" href="<?= url('lapor') ?>">Laporkan Infrastruktur</a>
            </div>
        </div>
        <figure class="hero-figure" data-gallery data-gallery-interval="7000" aria-roledescription="korsel" aria-label="Foto Kaligua">
            <?php
            $heroFiles = destinationGalleryFiles(['slug' => 'kebun-teh-kaligua']);
            if (!$heroFiles) {
                $heroFiles = ['kebun-teh-kaligua/01.jpg'];
            }
            foreach ($heroFiles as $heroIndex => $heroFile): ?>
                <img class="hero-slide<?= $heroIndex === 0 ? ' is-active' : '' ?>" src="assets/images/<?= e($heroFile) ?>"
                     alt="<?= $heroIndex === 0 ? 'Hamparan kebun teh di perbukitan Kaligua' : 'Kebun teh Kaligua — foto ' . ($heroIndex + 1) ?>"
                     <?= $heroIndex === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                     decoding="async" <?= $heroIndex === 0 ? '' : 'aria-hidden="true"' ?>>
            <?php endforeach; ?>
            <figcaption><a href="<?= e(url('destinasi', ['slug' => 'kebun-teh-kaligua'])) ?>">Kebun teh Kaligua</a></figcaption>
        </figure>
    </div>
</section>
<div class="wrap services-layout">
    <nav class="services-grid" aria-label="Akses cepat">
        <a href="#profil">
            <span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7M5 9v11h14V9m-9 11v-6h4v6"/></svg></span>
            <strong>Profil desa</strong><span>Wilayah dan layanan balai desa</span>
        </a>
        <a href="<?= url('kependudukan') ?>">
            <span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2m2-15a3 3 0 0 1 0 6m4 9v-2a4 4 0 0 0-3-4"/></svg></span>
            <strong>Kependudukan</strong><span>Statistik dan panduan administrasi</span>
        </a>
        <a href="<?= url('laporan') ?>">
            <span class="service-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 8h6m-6 4h6m-6 4h4"/></svg></span>
            <strong>Pantau laporan</strong><span>Progres penanganan infrastruktur</span>
        </a>
    </nav>
    <dl class="profile-facts village-service-facts" aria-label="Informasi layanan balai desa">
        <div><dt>Fokus pelayanan</dt><dd><?= e($profile['service_focus'] ?? '') ?></dd></div>
        <div><dt>Jam balai desa</dt><dd><?= e($profile['office_hours'] ?? 'Belum tersedia') ?></dd></div>
        <div><dt>Kontak balai desa</dt><dd><?= e($profile['office_contact'] ?? 'Belum tersedia') ?><br><a href="https://paguyangan.brebeskab.go.id/kontak-kami/">Kanal informasi kecamatan</a></dd></div>
    </dl>
</div>
<section class="wrap section profile-overview" id="profil">
    <p class="eyebrow">PROFIL DESA</p>
    <h2>Sekilas Paguyangan</h2>
    <p class="section-description"><?= e($profile['geography'] ?? 'Data profil tersedia setelah penyiapan basis data.') ?></p>
    <a class="inline-link" href="<?= url('kependudukan') ?>">Lihat ringkasan kependudukan</a>
</section>
<?php if ($destinations): ?>
<section class="tour-band">
    <div class="wrap section">
        <div class="section-heading">
            <div><p class="eyebrow">WISATA SEKITAR PAGUYANGAN</p><h2>Jelajah Brebes selatan</h2></div>
            <a class="button button-outline" href="<?= url('wisata') ?>">Lihat semua destinasi</a>
        </div>
        <?php require __DIR__ . '/partials/destination-cards.php'; ?>
    </div>
</section>
<?php endif; ?>
