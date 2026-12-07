<?php heading('Layanan warga', $title, 'Ringkasan warga terdata, sebaran wilayah, dan panduan administrasi desa.'); ?>
<div class="wrap page-content">
    <?php if (config()['demo']): ?><p class="feedback feedback-info" role="status">Angka pada halaman ini berasal dari data simulasi untuk proyek kuliah.</p><?php endif; ?>
    <dl class="stats-grid stats-four" aria-label="Statistik penduduk">
        <div><dt>Warga terdata</dt><dd><?= countLabel($stats['residents']) ?></dd></div>
        <div><dt>Kartu keluarga</dt><dd><?= countLabel($stats['families']) ?></dd></div>
        <div><dt>Laki-laki</dt><dd><?= countLabel($stats['male']) ?></dd></div>
        <div><dt>Perempuan</dt><dd><?= countLabel($stats['female']) ?></dd></div>
    </dl>
    <div class="split-grid">
        <section class="panel" aria-labelledby="wilayah"><h2 id="wilayah">Sebaran RT/RW</h2>
            <p><?= countLabel($stats['rt_total']) ?> RT · <?= countLabel($stats['rw_total']) ?> RW memiliki data penduduk aktif.</p>
            <?php if ($areas): ?>
                <div class="table-scroll" tabindex="0" role="region" aria-label="Tabel sebaran wilayah">
                    <table><thead><tr><th scope="col">RT</th><th scope="col">RW</th><th scope="col">Warga terdata</th></tr></thead><tbody>
                        <?php foreach ($areas as $area): ?><tr><td><?= e($area['rt']) ?></td><td><?= e($area['rw']) ?></td><td><?= countLabel($area['total']) ?></td></tr><?php endforeach; ?>
                    </tbody></table>
                </div>
            <?php else: ?><p>Belum ada rincian RT/RW yang dapat ditampilkan.</p><?php endif; ?>
        </section>
        <section class="panel guide" aria-labelledby="panduan"><h2 id="panduan">Panduan administrasi</h2>
            <dl>
                <div><dt>Pembaruan KK</dt><dd>Siapkan KK dan dokumen pendukung perubahan. Tanyakan kelengkapan sesuai jenis perubahan kepada petugas.</dd></div>
                <div><dt>Surat pindah</dt><dd>Catat alamat asal dan tujuan. Konfirmasi alur pengajuan melalui kanal pemerintah kecamatan.</dd></div>
                <div><dt>Perubahan data penduduk</dt><dd>Bawa dokumen yang menunjukkan perubahan. Petugas desa akan membantu memeriksa data.</dd></div>
            </dl>
            <a class="inline-link" href="https://paguyangan.brebeskab.go.id/kontak-kami/">Kontak informasi kecamatan</a>
        </section>
    </div>
</div>
