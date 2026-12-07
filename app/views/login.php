<?php heading('Akses petugas', $title, 'Masuk untuk mengelola data penduduk dan menindaklanjuti laporan warga.'); ?>
<div class="wrap page-content">
    <form class="panel auth-card form-grid" method="post" action="<?= url('masuk') ?>">
        <?= csrfField() ?>
        <?php formErrors($errors); ?>
        <?php field('username', 'Nama pengguna', compact('username'), $errors, ['wide' => true, 'maxlength' => 64, 'autocomplete' => 'username']); ?>
        <?php field('password', 'Kata sandi', [], $errors, ['type' => 'password', 'wide' => true, 'maxlength' => 72, 'autocomplete' => 'current-password']); ?>
        <div class="form-actions"><button class="button button-primary" type="submit">Masuk</button></div>
    </form>
</div>
