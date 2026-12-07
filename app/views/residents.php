<?php heading('Area petugas', $title, 'Lihat statistik resmi desa dan kelola catatan penduduk.'); ?>
<div class="wrap page-content">
    <?php require __DIR__ . '/partials/population-summary.php'; ?>
    <section class="panel resident-records" aria-labelledby="rekap-penduduk">
        <div class="section-heading">
            <div>
                <h2 id="rekap-penduduk">Rekap penduduk</h2>
                <?php if (config()['demo']): ?>
                    <p>Mode simulasi. Data awal pada daftar ini berupa contoh untuk uji coba.</p>
                <?php endif; ?>
            </div>
            <a class="button button-primary" href="<?= url('petugas-form-penduduk') ?>">Tambah penduduk</a>
        </div>
        <nav class="pills" aria-label="Status data penduduk">
            <a href="<?= url('petugas-penduduk') ?>" <?= !$archived ? 'aria-current="true"' : '' ?>>Data aktif</a>
            <a href="<?= e(url('petugas-penduduk', ['arsip' => 1])) ?>" <?= $archived ? 'aria-current="true"' : '' ?>>Arsip</a>
        </nav>
        <form class="filter-bar residents-filter" method="get" action="index.php">
            <input type="hidden" name="p" value="petugas-penduduk">
            <?php if ($archived): ?><input type="hidden" name="arsip" value="1"><?php endif; ?>
            <label>Cari penduduk<input type="search" name="q" value="<?= e($search) ?>" placeholder="Nama, NIK, atau RT/RW" maxlength="120"></label>
            <label>RT<input name="rt" value="<?= e($rt) ?>" inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3" placeholder="Semua"></label>
            <label>RW<input name="rw" value="<?= e($rw) ?>" inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3" placeholder="Semua"></label>
            <button class="button button-primary" type="submit">Terapkan</button>
            <?php if ($search || $rt || $rw): ?><a class="button button-outline" href="<?= e(url('petugas-penduduk', $archived ? ['arsip' => 1] : [])) ?>">Bersihkan</a><?php endif; ?>
        </form>
        <p class="results-count"><?= countLabel($total) ?> data <?= $archived ? 'arsip' : 'aktif' ?></p>
        <?php if (!$residents): ?>
            <div class="empty"><h2>Belum ada data yang sesuai</h2><p>Coba sesuaikan pencarian atau filter RT/RW.</p></div>
        <?php else: ?>
            <div class="table-scroll" tabindex="0" role="region" aria-label="Tabel rekap penduduk">
                <table class="resident-table">
                    <thead><tr><th scope="col">Nama lengkap</th><th scope="col">NIK</th><th scope="col">No. KK</th><th scope="col">RT/RW</th><th scope="col">Jenis kelamin</th><th scope="col">Tindakan</th></tr></thead>
                    <tbody>
                    <?php foreach ($residents as $item): ?>
                        <tr><th scope="row"><?= e($item['name']) ?></th><td><?= e($item['nik']) ?></td><td><?= e($item['family_no']) ?></td>
                            <td><?= e($item['rt']) ?>/<?= e($item['rw']) ?></td><td><?= e(GENDERS[$item['gender']]) ?></td>
                            <td><div class="table-actions">
                                <a href="<?= e(url('petugas-form-penduduk', ['id' => $item['id']])) ?>"><?= $archived ? 'Lihat' : 'Lihat / Edit' ?></a>
                                <form method="post" action="<?= e(url('petugas-arsip', ['id' => $item['id']])) ?>" <?= $archived ? '' : 'data-confirm="Arsipkan data penduduk ini?"' ?>>
                                    <?= csrfField() ?><button class="text-button" type="submit" name="action" value="<?= $archived ? 'pulihkan' : 'arsip' ?>"><?= $archived ? 'Pulihkan' : 'Arsipkan' ?></button>
                                </form>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php pager('petugas-penduduk', array_filter(['arsip' => $archived ? '1' : '', 'q' => $search, 'rt' => $rt, 'rw' => $rw]), $page, $lastPage); ?>
        <?php endif; ?>
    </section>
</div>
