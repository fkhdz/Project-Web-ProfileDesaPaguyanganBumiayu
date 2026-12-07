<?php if (!$staff): ?><div class="page-banner"><?php endif; ?>
<?php heading($staff ? 'Area petugas' : 'Layanan warga', $title, $staff ? 'Verifikasi laporan warga dan catat progres penanganan.' : 'Laporkan kerusakan fasilitas umum dan pantau tindak lanjutnya.'); ?>
<?php if (!$staff): ?></div><?php endif; ?>
<section class="wrap page-content<?= $staff ? '' : ' public-reports' ?>">
    <?php if ($staff && config()['demo']): ?><p class="feedback feedback-info" role="status">Papan laporan ini berjalan dalam mode simulasi proyek kuliah.</p><?php endif; ?>
    <?php if ($staff): ?>
    <dl class="stats-grid" aria-label="Ringkasan laporan">
        <div><dt>Total laporan</dt><dd><span><?= countLabel($stats['total']) ?></span></dd></div>
        <div><dt>Dalam penanganan</dt><dd><span><?= countLabel($stats['processing']) ?></span></dd></div>
        <div><dt>Selesai ditangani</dt><dd><span><?= countLabel($stats['resolved']) ?></span></dd></div>
    </dl>
    <?php endif; ?>
    <?php if (!$staff && config()['demo']): ?><p class="report-demo-note">Data laporan simulasi untuk proyek kuliah.</p><?php endif; ?>
    <div class="section-heading board-heading">
        <div><h2>Daftar laporan</h2><?php if (!$staff): ?><p>Identitas dan kontak pelapor hanya dapat diakses petugas.</p><?php endif; ?></div>
        <?php if (!$staff): ?><a class="button button-primary" href="<?= url('lapor') ?>">Buat laporan</a><?php endif; ?>
    </div>
    <?php $route = $staff ? 'petugas-laporan' : 'laporan'; ?>
    <form class="filter-bar report-filter" method="get" action="index.php">
        <input type="hidden" name="p" value="<?= e($route) ?>">
        <label>Status<select name="status"><option value="">Semua status</option><?php selectOptions(REPORT_STATUSES, $status); ?></select></label>
        <label>Kategori<select name="kategori"><option value="">Semua kategori</option><?php selectOptions(REPORT_CATEGORIES, $category); ?></select></label>
        <button class="button button-outline" type="submit">Terapkan filter</button>
    </form>
    <div class="report-board">
        <div class="report-board-results">
    <?php if (!$reports): ?><div class="empty"><h3>Tidak ada laporan sesuai filter</h3><a class="inline-link" href="<?= e(url($route)) ?>">Lihat semua laporan</a></div><?php endif; ?>
    <div class="report-list">
        <?php foreach ($reports as $report): ?>
            <article class="report-row" id="laporan-<?= e($report['id']) ?>">
                <div>
                    <p class="card-meta"><?= reportCode($report['id']) ?> · <?= e(REPORT_CATEGORIES[$report['category']]) ?> · <?= e(formatDate($report['created_at'])) ?></p>
                    <h3><?= e($staff ? $report['title'] : (($report['status'] !== 'menunggu' && $report['public_title']) ? $report['public_title'] : REPORT_CATEGORIES[$report['category']])) ?></h3>
                    <p>RT <?= e($report['rt']) ?> / RW <?= e($report['rw']) ?><?php if ($staff): ?> · <?= e($report['location']) ?><?php endif; ?> · Urgensi <?= e(mb_strtolower(REPORT_URGENCIES[$report['urgency']])) ?></p>
                    <?php if ($report['follow_up'] && ($staff || $report['status'] !== 'menunggu')): ?><p class="report-note"><?= e($report['follow_up']) ?></p><?php endif; ?>
                </div>
                <div class="report-actions"><?php statusBadge($report['status']); ?>
                    <?php if ($staff): ?><a class="inline-link" href="<?= e(url('petugas-detail-laporan', ['id' => $report['id']])) ?>">Buka laporan</a><?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php pager($route, array_filter(['kategori' => $category, 'status' => $status]), $page, $lastPage); ?>
        </div>
    <?php if (!$staff): ?>
        <dl class="stats-grid stats-gradient" aria-label="Ringkasan laporan">
            <div><dt>Total laporan</dt><dd><span><?= countLabel($stats['total']) ?></span></dd></div>
            <div><dt>Dalam penanganan</dt><dd><span><?= countLabel($stats['processing']) ?></span></dd></div>
            <div><dt>Selesai ditangani</dt><dd><span><?= countLabel($stats['resolved']) ?></span></dd></div>
        </dl>
    <?php endif; ?>
    </div>
</section>
