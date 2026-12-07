<?php heading('Area petugas · ' . reportCode($report['id']), $report['title']); ?>
<section class="wrap page-content">
    <a class="back-link" href="<?= url('petugas-laporan') ?>">Kembali ke kelola laporan</a>
    <div class="split-grid report-detail-grid">
        <article class="panel">
            <?php statusBadge($report['status']); ?>
            <h2>Rincian warga</h2>
            <dl class="profile-facts detail-facts">
                <div><dt>Jenis dan urgensi</dt><dd><?= e(REPORT_CATEGORIES[$report['category']]) ?> · <?= e(REPORT_URGENCIES[$report['urgency']]) ?></dd></div>
                <div><dt>Lokasi</dt><dd>RT <?= e($report['rt']) ?> / RW <?= e($report['rw']) ?> · <?= e($report['location']) ?></dd></div>
                <div><dt>Kondisi</dt><dd class="preserve-lines"><?= e($report['description']) ?></dd></div>
                <div><dt>Pelapor</dt><dd><?= e($report['reporter_name'] ?: 'Tanpa nama') ?><br><?= e($report['contact']) ?></dd></div>
            </dl>
            <?php if ($report['photo_mime']): ?><img class="report-photo" src="<?= e(url('petugas-foto-laporan', ['id' => $report['id']])) ?>" alt="Foto kondisi yang dikirim pelapor"><?php endif; ?>
        </article>
        <form class="panel form-grid" method="post" action="<?= e(url('petugas-detail-laporan', ['id' => $report['id']])) ?>">
            <?= csrfField() ?>
            <input type="hidden" name="previous_status" value="<?= e($report['status']) ?>">
            <input type="hidden" name="previous_update" value="<?= e($report['updated_at']) ?>">
            <h2>Tindak lanjut</h2>
            <?php formErrors($errors); ?>
            <?php
            field('status', 'Status laporan', $values, $errors, ['choices' => $allowedStatuses]);
            field('public_title', 'Judul untuk publik', $values, $errors, ['required' => false, 'maxlength' => 120, 'help' => 'Jika kosong, papan laporan menampilkan nama kategori.']);
            field('follow_up', 'Catatan tindak lanjut publik', $values, $errors, ['type' => 'textarea', 'required' => false, 'maxlength' => 800, 'help' => 'Catatan tampil setelah verifikasi. Hindari nama, kontak, dan alamat pribadi.']);
            ?>
            <div class="form-actions"><button class="button button-primary" type="submit">Simpan tindak lanjut</button></div>
        </form>
    </div>
</section>
