<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}
require __DIR__ . '/../app/database.php';

$username = $argv[1] ?? '';
if (!preg_match('/^[A-Za-z0-9_.-]{3,64}$/D', $username)) {
    fwrite(STDERR, "Penggunaan: php scripts/create-officer.php nama-pengguna\n");
    exit(1);
}
$password = bin2hex(random_bytes(16));
try {
    query('INSERT INTO officers (username, password_hash) VALUES (?, ?)', [$username, password_hash($password, PASSWORD_DEFAULT)]);
    echo "Akun $username dibuat. Kata sandi: $password\n";
} catch (PDOException $error) {
    fwrite(STDERR, (int) ($error->errorInfo[1] ?? 0) === 1062 ? "Nama pengguna sudah digunakan.\n" : "Akun gagal dibuat. Periksa konfigurasi database.\n");
    exit(1);
}
