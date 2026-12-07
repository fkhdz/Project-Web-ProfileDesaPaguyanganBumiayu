<?php heading('Lapor infrastruktur', $title, 'Ceritakan kerusakan yang Anda lihat di Desa Paguyangan. Sertakan lokasi agar petugas mudah menemukannya.'); ?>
<section class="wrap page-content">
    <?php if (config()['demo']): ?><p class="feedback feedback-info" role="status">Gunakan lokasi dan kontak fiktif saat mencoba formulir simulasi.</p><?php endif; ?>
    <a class="back-link" href="<?= url('laporan') ?>">Kembali ke daftar laporan</a>
    <form class="panel form-grid form-measure" method="post" enctype="multipart/form-data" action="<?= url('lapor') ?>">
        <?= csrfField() ?>
        <?php formErrors($errors); ?>
        <fieldset class="field-grid">
            <legend>Kondisi infrastruktur</legend>
            <?php
            field('title', 'Judul laporan', $values, $errors, ['wide' => true, 'minlength' => 4, 'maxlength' => 120, 'placeholder' => 'Contoh: Jalan berlubang dekat pos ronda']);
            field('category', 'Jenis kerusakan', $values, $errors, ['choices' => REPORT_CATEGORIES]);
            field('urgency', 'Tingkat urgensi', $values, $errors, ['choices' => REPORT_URGENCIES]);
            field('location', 'Lokasi spesifik atau patokan', $values, $errors, ['wide' => true, 'minlength' => 4, 'maxlength' => 180]);
            field('rt', 'RT', $values, $errors, ['inputmode' => 'numeric', 'maxlength' => 3, 'pattern' => '[0-9]{1,3}']);
            field('rw', 'RW', $values, $errors, ['inputmode' => 'numeric', 'maxlength' => 3, 'pattern' => '[0-9]{1,3}']);
            field('description', 'Deskripsi kondisi', $values, $errors, ['type' => 'textarea', 'wide' => true, 'minlength' => 10, 'maxlength' => 1500]);
            field('photo', 'Foto kondisi', $values, $errors, ['type' => 'file', 'wide' => true, 'required' => false, 'accept' => implode(',', REPORT_PHOTO_TYPES), 'help' => 'JPEG, PNG, atau WebP. Maksimal 2 MB.']);
            ?>
            <div class="field-wide" data-photo-preview hidden><img class="photo-preview" alt="Pratinjau foto kondisi"></div>
            <p class="field-wide field-error" data-photo-error role="alert" hidden></p>
        </fieldset>
        <fieldset class="field-grid">
            <legend>Kontak pelapor</legend>
            <p class="field-wide form-note">Nama dan kontak Anda hanya dapat dilihat petugas untuk keperluan verifikasi.</p>
            <?php
            field('reporter_name', 'Nama pelapor', $values, $errors, ['maxlength' => 120, 'required' => false, 'autocomplete' => 'name']);
            field('contact', 'Kontak', $values, $errors, ['maxlength' => 100, 'placeholder' => 'Nomor telepon atau email']);
            ?>
        </fieldset>
        <div class="form-actions"><button class="button button-primary" type="submit">Kirim laporan</button></div>
    </form>
</section>
