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

function destinationImage(array $item, string $class = ''): void
{
    $name = $item['image_file'];
    if (preg_match('/^[a-z0-9-]+\.(jpg|png|webp)$/D', $name)):
        ?>
        <img class="<?= e($class) ?>" src="assets/images/<?= e($name) ?>" alt="<?= e($item['image_alt']) ?>" decoding="async" loading="lazy">
    <?php endif;
}
