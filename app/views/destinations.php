<?php heading('Katalog destinasi', $title, 'Temukan wisata alam dan pengalaman lokal di sekitar Paguyangan dan Bumiayu.'); ?>
<section class="wrap page-content" aria-label="Katalog wisata">
    <form class="filter-bar tourism-filter" method="get" action="index.php">
        <input type="hidden" name="p" value="wisata">
        <label>Cari nama tempat<input type="search" name="q" value="<?= e($search) ?>" placeholder="Contoh: Kaligua" maxlength="100"></label>
        <button class="button button-primary" type="submit">Cari wisata</button>
        <?php if ($category): ?><input type="hidden" name="kategori" value="<?= e($category) ?>"><?php endif; ?>
    </form>
    <nav class="pills" aria-label="Kategori wisata">
        <?php foreach (['' => 'Semua'] + DESTINATION_CATEGORIES as $key => $label): ?>
            <a href="<?= e(url('wisata', array_filter(['kategori' => $key, 'q' => $search], static fn($v) => $v !== ''))) ?>" <?= $category === $key ? 'aria-current="true"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
    </nav>
    <h2 class="sr-only">Hasil pencarian</h2>
    <?php if (!$destinations): ?>
        <div class="empty"><h2>Destinasi tidak ditemukan</h2><p>Coba nama tempat atau kategori lain.</p><a class="inline-link" href="<?= url('wisata') ?>">Tampilkan semua destinasi</a></div>
    <?php else: ?>
        <p class="results-count"><?= countLabel(count($destinations)) ?> destinasi</p>
        <?php require __DIR__ . '/partials/destination-cards.php'; ?>
    <?php endif; ?>
</section>
