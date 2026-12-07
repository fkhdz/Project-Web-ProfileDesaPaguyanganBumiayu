<?php $archived = !empty($resident['archived_at']); ?>
<?php heading('Area petugas', $title, $archived ? 'Data ini berada di arsip.' : 'Lengkapi data sesuai dokumen kependudukan.'); ?>
<section class="wrap page-content">
    <a class="back-link" href="<?= e(url('petugas-penduduk', $archived ? ['arsip' => 1] : [])) ?>">Kembali ke rekap penduduk</a>
    <form class="panel form-grid form-measure" method="post" action="<?= e(url('petugas-form-penduduk', $id ? ['id' => $id] : [])) ?>">
        <?= csrfField() ?>
        <?php formErrors($errors); ?>
        <fieldset class="field-grid" <?= $archived ? 'disabled' : '' ?>>
            <legend class="sr-only">Data penduduk</legend>
            <?php
            $digits = ['inputmode' => 'numeric', 'maxlength' => 16, 'pattern' => '[0-9]{16}'];
            $area = ['inputmode' => 'numeric', 'maxlength' => 3, 'pattern' => '[0-9]{1,3}'];
            field('name', 'Nama lengkap', $values, $errors, ['maxlength' => 120, 'wide' => true]);
            field('nik', 'NIK', $values, $errors, $digits);
            field('family_no', 'No. KK', $values, $errors, $digits);
            field('gender', 'Jenis kelamin', $values, $errors, ['choices' => GENDERS]);
            field('birth_date', 'Tanggal lahir', $values, $errors, ['type' => 'date', 'min' => '1900-01-01', 'max' => date('Y-m-d')]);
            field('rt', 'RT', $values, $errors, $area);
            field('rw', 'RW', $values, $errors, $area);
            field('relationship', 'Hubungan dalam keluarga', $values, $errors, ['choices' => RELATIONSHIPS]);
            field('residence_status', 'Status kependudukan', $values, $errors, ['choices' => RESIDENCE_STATUSES]);
            field('contact', 'No. kontak', $values, $errors, ['type' => 'tel', 'maxlength' => 25, 'wide' => true]);
            ?>
        </fieldset>
        <?php if (!$archived): ?>
            <div class="form-actions"><button class="button button-primary" type="submit">Simpan data</button><a class="button button-outline" href="<?= url('petugas-penduduk') ?>">Batal</a></div>
        <?php endif; ?>
    </form>
</section>
