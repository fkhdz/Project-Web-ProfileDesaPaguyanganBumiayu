<div class="page-banner">
    <?php heading('Layanan warga', $title, 'Ringkasan warga terdata, sebaran wilayah, dan panduan administrasi desa.'); ?>
</div>
<div class="wrap page-content">
    <section class="panel guide population-guide" aria-labelledby="panduan"><h2 id="panduan">Panduan administrasi</h2>
        <dl>
            <div><dt>Pembaruan KK</dt><dd>Siapkan KK dan dokumen pendukung perubahan. Tanyakan kelengkapan sesuai jenis perubahan kepada petugas.</dd></div>
            <div><dt>Surat pindah</dt><dd>Catat alamat asal dan tujuan. Konfirmasi alur pengajuan melalui kanal pemerintah kecamatan.</dd></div>
            <div><dt>Perubahan data penduduk</dt><dd>Bawa dokumen yang menunjukkan perubahan. Petugas desa akan membantu memeriksa data.</dd></div>
        </dl>
        <a class="inline-link" href="https://paguyangan.brebeskab.go.id/kontak-kami/">Kontak informasi kecamatan</a>
    </section>
    <section class="panel" aria-labelledby="wilayah">
        <h2 id="wilayah">Sebaran RT/RW</h2>
        <p><?= countLabel($stats['rt_total']) ?> RT · <?= countLabel($stats['rw_total']) ?> RW memiliki data penduduk aktif.</p>
        <div class="split-grid population-breakdown">
            <div class="population-area">
                <?php if ($areas): ?>
                    <div class="table-scroll" tabindex="0" role="region" aria-label="Tabel sebaran wilayah">
                        <table><thead><tr><th scope="col">RT</th><th scope="col">RW</th><th scope="col">Warga terdata</th></tr></thead><tbody>
                            <?php foreach ($areas as $area): ?>
                                <tr>
                                    <td><?= e($area['rt']) ?></td>
                                    <td><?= e($area['rw']) ?></td>
                                    <td><?= countLabel($area['total']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody></table>
                    </div>
                <?php else: ?><p>Belum ada rincian RT/RW yang dapat ditampilkan.</p><?php endif; ?>
            </div>
            <dl class="stats-grid stats-gradient population-stats" aria-label="Statistik penduduk">
                <div><dt>Warga terdata</dt><dd><span><?= countLabel($stats['residents']) ?></span></dd></div>
                <div><dt>Kartu keluarga</dt><dd><span><?= countLabel($stats['families']) ?></span></dd></div>
                <div><dt>Laki-laki</dt><dd><span><?= countLabel($stats['male']) ?></span></dd></div>
                <div><dt>Perempuan</dt><dd><span><?= countLabel($stats['female']) ?></span></dd></div>
            </dl>
        </div>
    </section>
</div>
