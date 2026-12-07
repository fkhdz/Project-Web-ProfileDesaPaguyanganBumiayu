<div class="page-banner">
    <?php heading('Layanan warga', $title, 'Statistik resmi Desa Paguyangan, Kecamatan Paguyangan, dan panduan administrasi desa.'); ?>
</div>
<div class="wrap page-content">
    <section class="panel population-summary" aria-labelledby="statistik">
        <h2 id="statistik">Statistik Desa Paguyangan</h2>
        <?php if ($stats): ?>
            <p>Tahun data <?= e($stats['data_year']) ?> · BPS Kabupaten Brebes</p>
            <div class="split-grid population-breakdown">
                <dl class="stats-grid stats-gradient population-stats" aria-label="Statistik penduduk">
                    <div><dt>Jumlah penduduk</dt><dd><span><?= countLabel($stats['residents']) ?> <small>jiwa</small></span></dd></div>
                    <div><dt>Laki-laki</dt><dd><span><?= countLabel($stats['male']) ?> <small>jiwa</small></span></dd></div>
                    <div><dt>Perempuan</dt><dd><span><?= countLabel($stats['female']) ?> <small>jiwa</small></span></dd></div>
                    <div><dt>Kepadatan penduduk</dt><dd><span><?= countLabel($stats['density_per_km2']) ?> <small>jiwa/km²</small></span></dd></div>
                </dl>
                <section class="population-area" aria-labelledby="wilayah">
                    <h3 id="wilayah">Wilayah administratif</h3>
                    <div class="table-scroll" tabindex="0" role="region" aria-label="Jumlah RT dan RW">
                        <table>
                            <thead><tr><th scope="col">Rukun Tetangga (RT)</th><th scope="col">Rukun Warga (RW)</th></tr></thead>
                            <tbody><tr><td><?= countLabel($stats['rt_total']) ?></td><td><?= countLabel($stats['rw_total']) ?></td></tr></tbody>
                        </table>
                    </div>
                    <p>Jumlah KK dan rincian penduduk per RT/RW tidak dicantumkan dalam tabel yang dirujuk.</p>
                </section>
            </div>
            <p class="population-source">
                Sumber BPS Kabupaten Brebes, <cite><a href="<?= e($stats['publication_url']) ?>"><?= e($stats['publication_title']) ?></a></cite>.
                Gunakan Tabel 3.1 (hlm. 27–28) untuk data penduduk dan Tabel 2.1.1 (hlm. 17) untuk jumlah RT/RW.
            </p>
        <?php else: ?>
            <p>Data resmi kependudukan belum tersedia di portal.</p>
        <?php endif; ?>
    </section>
    <section class="panel guide population-guide" aria-labelledby="panduan">
        <h2 id="panduan">Panduan administrasi</h2>
        <dl>
            <div><dt>Pembaruan KK</dt><dd>Siapkan KK dan dokumen pendukung perubahan. Tanyakan kelengkapan sesuai jenis perubahan kepada petugas.</dd></div>
            <div><dt>Surat pindah</dt><dd>Catat alamat asal dan tujuan. Konfirmasi alur pengajuan melalui kanal pemerintah kecamatan.</dd></div>
            <div><dt>Perubahan data penduduk</dt><dd>Bawa dokumen yang menunjukkan perubahan. Petugas desa akan membantu memeriksa data.</dd></div>
        </dl>
        <a class="inline-link" href="https://paguyangan.brebeskab.go.id/kontak-kami/">Kontak informasi kecamatan</a>
    </section>
</div>
