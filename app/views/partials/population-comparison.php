<?php
$villages = $stats['villages'];
$totalPopulation = array_sum(array_column($villages, 'residents'));
?>
<?php if ($totalPopulation > 0): ?>
    <figure class="population-comparison" data-population-chart aria-labelledby="grafik-desa">
        <figcaption>
            <h4 id="grafik-desa">Penduduk per desa</h4>
            <p>Kecamatan Paguyangan · <?= countLabel($totalPopulation) ?> jiwa</p>
        </figcaption>
        <div class="population-chart">
            <div class="population-donut" data-population-donut aria-hidden="true" hidden>
                <div class="population-donut-label">
                    <strong><?= e(number_format(100 * $stats['residents'] / $totalPopulation, 1, ',', '.')) ?>%</strong>
                    <span>Paguyangan</span>
                </div>
            </div>
            <ul class="population-legend" aria-label="Jumlah penduduk per desa dalam jiwa">
                <?php foreach ($villages as $village): ?>
                    <?php $featured = $village['village_name'] === 'Paguyangan'; ?>
                    <li class="<?= $featured ? 'population-featured' : '' ?>" data-population-count="<?= e((int) $village['residents']) ?>">
                        <?php if ($featured): ?>
                            <strong>Desa Paguyangan</strong>
                        <?php else: ?>
                            <span><?= e($village['village_name']) ?></span>
                        <?php endif; ?>
                        <span class="population-legend-value"><?= countLabel($village['residents']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </figure>
<?php endif; ?>
