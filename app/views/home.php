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
        <figure class="hero-figure">
            <img src="assets/images/kaligua.jpg" alt="Barisan tanaman teh di perbukitan Kaligua" fetchpriority="high">
            <figcaption><a href="<?= e(url('destinasi', ['slug' => 'kebun-teh-kaligua'])) ?>">Ilustrasi perbukitan Kaligua</a></figcaption>
        </figure>
    </div>
</section>
<section class="services-band" aria-label="Akses cepat">
    <div class="wrap services-grid">
        <a href="#profil"><strong>Profil desa</strong><span>Wilayah dan layanan balai desa</span></a>
        <a href="<?= url('kependudukan') ?>"><strong>Kependudukan</strong><span>Statistik dan panduan administrasi</span></a>
        <a href="<?= url('laporan') ?>"><strong>Pantau laporan</strong><span>Progres penanganan infrastruktur</span></a>
    </div>
</section>
<section class="wrap section profile-grid" id="profil">
    <div><p class="eyebrow">PROFIL DESA</p><h2>Sekilas Paguyangan</h2>
        <p class="section-description"><?= e($profile['geography'] ?? 'Data profil tersedia setelah penyiapan basis data.') ?></p>
        <a class="inline-link" href="<?= url('kependudukan') ?>">Lihat ringkasan kependudukan</a>
    </div>
    <dl class="profile-facts">
        <div><dt>Fokus pelayanan</dt><dd><?= e($profile['service_focus'] ?? '') ?></dd></div>
        <div><dt>Jam balai desa</dt><dd><?= e($profile['office_hours'] ?? 'Belum tersedia') ?></dd></div>
        <div><dt>Kontak balai desa</dt><dd><?= e($profile['office_contact'] ?? 'Belum tersedia') ?><br><a href="https://paguyangan.brebeskab.go.id/kontak-kami/">Kanal informasi kecamatan</a></dd></div>
    </dl>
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
