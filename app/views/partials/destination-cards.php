<div class="destination-grid">
    <?php foreach ($destinations as $item): ?>
        <article class="destination-card">
            <a class="destination-photo" aria-label="<?= e($item['name']) ?>" href="<?= e(url('destinasi', ['slug' => $item['slug']])) ?>"><?php destinationImage($item); ?></a>
            <div class="card-body">
                <p class="card-meta"><?= e(DESTINATION_CATEGORIES[$item['category']]) ?> · <?= e($item['location']) ?></p>
                <h3><a href="<?= e(url('destinasi', ['slug' => $item['slug']])) ?>"><?= e($item['name']) ?></a></h3>
                <p><?= e($item['summary']) ?></p>
                <p class="card-hours"><?= e($item['hours']) ?> · <?= e($item['access_note']) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</div>
