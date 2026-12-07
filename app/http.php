<?php
declare(strict_types=1);

function sessionBoot(): void
{
    session_start([
        'name' => 'PAGUYANGAN_SESSION',
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    if (isset($_SESSION['officer'], $_SESSION['last_seen'])) {
        if (time() - $_SESSION['last_seen'] > 1800) {
            unset($_SESSION['officer'], $_SESSION['last_seen']);
            session_regenerate_id(true);
            flash('info', 'Sesi petugas berakhir. Silakan masuk lagi.');
        } else {
            $_SESSION['last_seen'] = time();
        }
    }
}

function input(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
}

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $page = 'home', array $parameters = [], string $anchor = ''): string
{
    $params = ($page === 'home' ? [] : ['p' => $page]) + $parameters;
    return 'index.php' . ($params ? '?' . http_build_query($params) : '') . ($anchor ? '#' . $anchor : '');
}

function redirect(string $page, array $parameters = [], string $anchor = ''): never
{
    header('Location: ' . url($page, $parameters, $anchor), true, 303);
    exit;
}

function csrfToken(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function checkCsrf(): void
{
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], input($_POST, 'csrf'))) {
        http_response_code(403);
        render('message', ['title' => 'Form perlu dimuat ulang', 'message' => 'Buka kembali halaman formulir, lalu kirim ulang isian Anda.']);
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = [$type, $message];
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    require __DIR__ . '/views/layout.php';
}

function notFound(): never
{
    http_response_code(404);
    render('message', ['title' => 'Halaman tidak ditemukan', 'message' => 'Periksa alamat atau kembali ke beranda Desa Paguyangan.']);
    exit;
}

function requireOfficer(): void
{
    if (!isset($_SESSION['officer'])) {
        flash('info', 'Masuk sebagai petugas untuk membuka halaman tersebut.');
        redirect('masuk');
    }
}

function pageId(): int
{
    return (int) (filter_var(input($_GET, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]) ?: 0);
}

function pageNumber(): int
{
    return (int) (filter_var(input($_GET, 'hal'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 1000000]]) ?: 1);
}

function validChoice(string $value, array $options): string
{
    return array_key_exists($value, $options) ? $value : '';
}

function readForm(array $keys): array
{
    $values = [];
    foreach ($keys as $key) {
        $values[$key] = input($_POST, $key);
    }
    return $values;
}

function rtRw(string $value): string
{
    return preg_match('/^[0-9]{1,3}$/D', $value) && (int) $value > 0 ? sprintf('%03d', (int) $value) : '';
}

function phoneValid(string $value): bool
{
    return (bool) preg_match('/^\+?[0-9][0-9 .()\-]{6,23}[0-9]$/D', $value)
        && strlen(preg_replace('/[^0-9]/', '', $value)) >= 8
        && strlen(preg_replace('/[^0-9]/', '', $value)) <= 16;
}

function countLabel(int|string|null $value): string
{
    return number_format((int) $value, 0, ',', '.');
}

function reportCode(int|string $id): string
{
    return 'PGY-' . sprintf('%04d', $id);
}

function formatDate(string $date): string
{
    $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $time = strtotime($date);
    return date('j', $time) . ' ' . $months[(int) date('n', $time)] . ' ' . date('Y', $time);
}
