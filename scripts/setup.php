<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../app/database.php';
require __DIR__ . '/../database/content.php';
require __DIR__ . '/../database/demo.php';

$demo = in_array('--demo', $argv, true);
if ($demo && !config()['demo']) {
    fwrite(STDERR, "Aktifkan demo pada konfigurasi database simulasi sebelum menjalankan --demo.\n");
    exit(1);
}

try {
    foreach (['schema.sql', 'population-bps.sql'] as $databaseFile) {
        foreach (explode(';', file_get_contents(__DIR__ . '/../database/' . $databaseFile)) as $sql) {
            if (trim($sql) !== '') {
                db()->exec($sql);
            }
        }
    }
    db()->beginTransaction();
    query(
        'INSERT INTO village_profile (id, name, district, regency, intro, geography, service_focus, office_hours, office_contact)
         VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id=id',
        $profile
    );
    foreach ($destinations as $destination) {
        query(
            'INSERT INTO destinations (slug, name, category, location, summary, description, route, tips, hours, access_note,
             image_file, image_alt, source_url, featured)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE id=id',
            $destination
        );
    }
    db()->commit();
    if ($demo) {
        seedDemo();
        echo "Data simulasi siap. Akun petugas-demo / PaguyanganDemo!2026\n";
    }
    echo "Skema, profil, dan katalog siap.\n";
} catch (PDOException $error) {
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    exit(1);
}
