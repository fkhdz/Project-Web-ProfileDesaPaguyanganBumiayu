<?php
declare(strict_types=1);

function field(string $key, string $label, array $values, array $errors, array $options = []): void
{
    $value = $values[$key] ?? '';
    $error = $errors[$key] ?? '';
    $type = $options['type'] ?? 'text';
    $help = $options['help'] ?? '';
    $required = $options['required'] ?? true;
    $description = trim(($help ? $key . '-help ' : '') . ($error ? $key . '-error' : ''));
    $common = ' id="' . e($key) . '" name="' . e($key) . '"' . ($required ? ' required' : '') .
        ($description ? ' aria-describedby="' . e($description) . '"' : '') . ($error ? ' aria-invalid="true"' : '');
    $attrs = '';
    foreach (['maxlength', 'minlength', 'pattern', 'inputmode', 'autocomplete', 'min', 'max', 'accept', 'placeholder'] as $attribute) {
        if (isset($options[$attribute])) {
            $attrs .= ' ' . $attribute . '="' . e($options[$attribute]) . '"';
        }
    }
    ?>
    <div class="field <?= !empty($options['wide']) ? 'field-wide' : '' ?>">
        <label for="<?= e($key) ?>"><?= e($label) ?><?= $required ? '' : ' <span class="optional">(opsional)</span>' ?></label>
        <?php if (isset($options['choices'])): ?>
            <select<?= $common ?>><option value="">Pilih <?= e(mb_strtolower($label)) ?></option>
                <?php selectOptions($options['choices'], $value); ?>
            </select>
        <?php elseif ($type === 'textarea'): ?>
            <textarea rows="4"<?= $common . $attrs ?>><?= e($value) ?></textarea>
        <?php else: ?>
            <input type="<?= e($type) ?>"<?= $common . $attrs ?><?= in_array($type, ['file', 'password'], true) ? '' : ' value="' . e($value) . '"' ?>>
        <?php endif; ?>
        <?php if ($help): ?><small id="<?= e($key) ?>-help"><?= e($help) ?></small><?php endif; ?>
        <?php if ($error): ?><p class="field-error" id="<?= e($key) ?>-error"><?= e($error) ?></p><?php endif; ?>
    </div>
    <?php
}

function selectOptions(array $options, string $selected): void
{
    foreach ($options as $value => $label) {
        ?>
        <option value="<?= e($value) ?>" <?= (string) $value === $selected ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php
    }
}

function formErrors(array $errors): void
{
    if (!$errors) {
        return;
    }
    ?>
    <div class="feedback feedback-error" role="alert">
        <strong><?= e($errors['login'] ?? 'Periksa kembali isian yang ditandai.') ?></strong>
    </div>
    <?php
}

function heading(string $label, string $title, string $summary = ''): void
{
    ?>
    <header class="page-heading wrap">
        <p class="eyebrow"><?= e($label) ?></p>
        <h1><?= e($title) ?></h1>
        <?php if ($summary): ?><p><?= e($summary) ?></p><?php endif; ?>
    </header>
    <?php
}

function pager(string $route, array $parameters, int $page, int $lastPage): void
{
    if ($lastPage < 2) {
        return;
    }
    ?>
    <nav class="pager" aria-label="Paginasi">
        <?php if ($page > 1): ?><a class="button button-outline" href="<?= e(url($route, $parameters + ['hal' => $page - 1])) ?>">Sebelumnya</a><?php endif; ?>
        <span>Halaman <?= $page ?> / <?= $lastPage ?></span>
        <?php if ($page < $lastPage): ?><a class="button button-outline" href="<?= e(url($route, $parameters + ['hal' => $page + 1])) ?>">Berikutnya</a><?php endif; ?>
    </nav>
    <?php
}

function statusBadge(string $status): void
{
    ?><span class="status status-<?= e($status) ?>"><?= e(REPORT_STATUSES[$status]) ?></span><?php
}

function destinationGalleryFiles(array $item): array
{
    $slug = preg_replace('/[^a-z0-9-]/', '', strtolower($item['slug'] ?? ''));
    if ($slug === '') {
        return [];
    }
    $directory = __DIR__ . '/../../../public/assets/images/' . $slug;
    if (!is_dir($directory)) {
        return [];
    }
    $files = [];
    foreach (scandir($directory) ?: [] as $file) {
        if (preg_match('/^[a-z0-9][a-z0-9-]*\.(jpg|jpeg|png|webp)$/i', $file) && is_file($directory . '/' . $file)) {
            $files[] = $slug . '/' . $file;
        }
    }
    natcasesort($files);
    return array_values($files);
}

function destinationImage(array $item, string $class = ''): void
{
    $files = destinationGalleryFiles($item);
    $src = $files[0] ?? '';
    if ($src === '' && preg_match('/^[a-z0-9][a-z0-9-]*\.(jpg|jpeg|png|webp)$/i', (string) $item['image_file'])) {
        $slug = preg_replace('/[^a-z0-9-]/', '', strtolower($item['slug'] ?? ''));
        $root = __DIR__ . '/../../../public/assets/images/';
        if ($slug !== '' && is_file($root . $slug . '/' . $item['image_file'])) {
            $src = $slug . '/' . $item['image_file'];
        } elseif (is_file($root . $item['image_file'])) {
            $src = $item['image_file'];
        }
    }
    if ($src === '') {
        return;
    }
    ?>
    <img class="<?= e($class) ?>" src="assets/images/<?= e($src) ?>" alt="<?= e($item['image_alt']) ?>" decoding="async" loading="lazy">
    <?php
}

function destinationGallery(array $item): void
{
    $files = destinationGalleryFiles($item);
    if (!$files) {
        destinationImage($item);
        return;
    }
    $name = $item['name'];
    $total = count($files);
    ?>
    <div class="gallery" data-gallery role="group" aria-roledescription="korsel" aria-label="Foto <?= e($name) ?>">
        <div class="gallery-track">
            <?php foreach ($files as $index => $file): ?>
                <img class="gallery-slide<?= $index === 0 ? ' is-active' : '' ?>"
                     src="assets/images/<?= e($file) ?>"
                     alt="<?= e($index === 0 ? $name : $name . ' — foto ' . ($index + 1)) ?>"
                     data-index="<?= $index ?>"
                     decoding="async"
                     loading="<?= $index === 0 ? 'eager' : 'lazy' ?>"
                     <?= $index === 0 ? 'fetchpriority="high"' : '' ?>
                     <?= $index === 0 ? '' : 'aria-hidden="true"' ?>>
            <?php endforeach; ?>
        </div>
        <?php if ($total > 1): ?>
            <button class="gallery-arrow gallery-prev" type="button" data-gallery-prev aria-label="Foto sebelumnya">
                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button class="gallery-arrow gallery-next" type="button" data-gallery-next aria-label="Foto berikutnya">
                <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
            <div class="gallery-dots" data-gallery-dots>
                <?php for ($dot = 0; $dot < $total; $dot++): ?>
                    <button class="gallery-dot<?= $dot === 0 ? ' is-active' : '' ?>" type="button"
                            data-gallery-dot="<?= $dot ?>" aria-label="Foto <?= $dot + 1 ?> dari <?= $total ?>"
                            <?= $dot === 0 ? 'aria-current="true"' : '' ?>></button>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}
