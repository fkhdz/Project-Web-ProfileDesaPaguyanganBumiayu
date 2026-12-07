<?php
declare(strict_types=1);

require __DIR__ . '/../app/database.php';
require __DIR__ . '/../app/http.php';
require __DIR__ . '/../app/modules/content.php';
require __DIR__ . '/../app/modules/residents.php';
require __DIR__ . '/../app/modules/reports.php';
require __DIR__ . '/../app/modules/auth.php';

date_default_timezone_set('Asia/Jakarta');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; img-src 'self' blob:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
sessionBoot();

$page = input($_GET, 'p') ?: 'home';
$method = $_SERVER['REQUEST_METHOD'];
$routes = [
    'home' => ['GET', 'homePage'],
    'wisata' => ['GET', 'destinationsPage'],
    'destinasi' => ['GET', 'destinationPage'],
    'kependudukan' => ['GET', 'populationPage'],
    'laporan' => ['GET', 'reportsPage'],
    'lapor' => ['GET|POST', 'reportForm'],
    'masuk' => ['GET|POST', 'loginPage'],
    'keluar' => ['POST', 'logout', true],
    'petugas-penduduk' => ['GET', 'residentsPage', true],
    'petugas-form-penduduk' => ['GET|POST', 'residentForm', true],
    'petugas-arsip' => ['POST', 'archiveResident', true],
    'petugas-laporan' => ['GET', 'reportsPage', true],
    'petugas-detail-laporan' => ['GET|POST', 'editReport', true],
    'petugas-foto-laporan' => ['GET', 'reportPhoto', true],
];

try {
    $route = $routes[$page] ?? null;
    if (!$route) {
        notFound();
    }
    [$methods, $handler] = $route;
    if (!in_array($method, explode('|', $methods), true)) {
        http_response_code(405);
        header('Allow: ' . str_replace('|', ', ', $methods));
        render('message', ['title' => 'Metode tidak tersedia', 'message' => 'Gunakan navigasi halaman untuk melanjutkan.']);
        exit;
    }
    if (!empty($route[2])) {
        requireOfficer();
    }
    if ($method === 'POST') {
        if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 3 * 1024 * 1024) {
            http_response_code(413);
            render('message', ['title' => 'Unggahan terlalu besar', 'message' => 'Kembali ke formulir dan pilih foto berukuran maksimal 2 MB.']);
            exit;
        }
        checkCsrf();
    }
    $handler();
} catch (PDOException $error) {
    error_log('Paguyangan database error: ' . $error->getCode());
    http_response_code(503);
    render('message', ['title' => 'Layanan database belum tersedia', 'message' => 'Coba lagi dalam beberapa saat. Untuk instalasi lokal, periksa konfigurasi dan jalankan penyiapan database di README.']);
}
