<section class="wrap page-content detail-page">
    <a class="back-link" href="<?= url('wisata') ?>">Kembali ke katalog wisata</a>
    <div class="detail-grid">
        <div>
            <p class="eyebrow"><?= e(DESTINATION_CATEGORIES[$destination['category']]) ?> · <?= e($destination['location']) ?></p>
            <h1><?= e($destination['name']) ?></h1>
            <p class="section-description"><?= e($destination['description']) ?></p>
            <dl class="profile-facts detail-facts">
                <div><dt>Rute dan lokasi</dt><dd><?= e($destination['route']) ?></dd></div>
                <div><dt>Jam kunjungan</dt><dd><?= e($destination['hours']) ?></dd></div>
                <div><dt>Akses</dt><dd><?= e($destination['access_note']) ?></dd></div>
                <div><dt>Tips berkunjung</dt><dd><?= e($destination['tips']) ?></dd></div>
            </dl>
            <div class="actions">
                <a class="button button-primary" href="<?= e('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($destination['name'] . ' Paguyangan Brebes')) ?>">Lihat peta</a>
                <button class="button button-outline" type="button" data-share hidden>Bagikan / Salin tautan</button>
            </div>
            <p class="share-message" role="status" data-share-message></p>
            <a class="inline-link" href="<?= e($destination['source_url']) ?>">Rujukan destinasi</a>
        </div>
        <figure class="detail-photo">
            <?php destinationGallery($destination); ?>
            <?php $photoCount = count(destinationGalleryFiles($destination)); ?>
            <figcaption><?= $photoCount > 1 ? 'Geser atau pakai tombol untuk melihat ' . $photoCount . ' foto' : 'Foto destinasi' ?></figcaption>
        </figure>
    </div>
</section>
