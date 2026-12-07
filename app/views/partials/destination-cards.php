<div class="destination-grid">
    <?php foreach ($destinations as $item): ?>
        <article class="destination-card">
            <a class="destination-photo" aria-label="<?= e($item['name']) ?>" href="<?= e(url('destinasi', ['slug' => $item['slug']])) ?>"><?php destinationImage($item); ?></a>
            <div class="card-body">
                <div class="destination-card-heading">
                    <h3><a href="<?= e(url('destinasi', ['slug' => $item['slug']])) ?>"><?= e($item['name']) ?></a></h3>
                    <span class="category-badge"><?= e(DESTINATION_CATEGORIES[$item['category']]) ?></span>
                </div>
                <p class="card-meta"><?= e($item['location']) ?></p>
                <p><?= e($item['summary']) ?></p>
                <p class="card-hours"><?= e($item['hours']) ?> · <?= e($item['access_note']) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</div>
