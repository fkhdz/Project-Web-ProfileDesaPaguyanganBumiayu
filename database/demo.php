<?php
declare(strict_types=1);

function seedDemo(): void
{
    query('CREATE TABLE IF NOT EXISTS demo_seed (id TINYINT UNSIGNED PRIMARY KEY) ENGINE=InnoDB');
    db()->beginTransaction();
    try {
        if (!query('INSERT IGNORE INTO demo_seed (id) VALUES (1)')->rowCount()) {
            db()->rollBack();
            return;
        }
        $households = [
            ['001', '001', ['Wira Contoh', 'Arum Contoh', 'Nara Contoh']],
            ['002', '001', ['Ratih Contoh', 'Dian Contoh', 'Wahyu Contoh']],
            ['001', '002', ['Bima Contoh', 'Rani Contoh']],
            ['002', '002', ['Galih Contoh', 'Ajeng Contoh']],
        ];
        $index = 0;
        foreach ($households as $family => [$rt, $rw, $names]) {
            foreach ($names as $member => $name) {
                ++$index;
                $gender = in_array($name, ['Wira Contoh', 'Dian Contoh', 'Wahyu Contoh', 'Bima Contoh', 'Galih Contoh'], true) ? 'L' : 'P';
                query(
                    'INSERT INTO residents (nik, name, family_no, gender, birth_date, rt, rw, relationship, residence_status, contact)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                    [sprintf('%016d', $index), $name, sprintf('%016d', $family + 100), $gender,
                        ['1987-04-23', '1991-08-12', '2012-05-16'][$member], $rt, $rw,
                        ['kepala', 'pasangan', 'anak'][$member], 'tetap', '0000000000']
                );
            }
        }
        $examples = [
            ['Lampu jalan padam dekat pos ronda', 'lampu', 'Simpang dekat pos ronda (simulasi)', '002', '001', 'sedang',
                'Dua lampu padam sejak beberapa malam.', 'menunggu', '', ''],
            ['Saluran tersumbat setelah hujan', 'jembatan', 'Saluran di dekat jalan lingkungan (simulasi)', '001', '002', 'tinggi',
                'Air meluap karena sampah menyumbat saluran.', 'diproses', 'Saluran lingkungan tersumbat', 'Petugas menjadwalkan pembersihan saluran.'],
            ['Tambalan jalan lingkungan selesai', 'jalan', 'Jalan penghubung lingkungan (simulasi)', '002', '002', 'rendah',
                'Permukaan jalan sebelumnya berlubang di tikungan.', 'selesai', 'Tambalan jalan lingkungan selesai', 'Lubang telah ditambal dan akses dibuka kembali.'],
        ];
        foreach ($examples as $report) {
            query(
                "INSERT INTO reports (title, category, location, rt, rw, urgency, description, status, public_title, follow_up, reporter_name, contact)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pelapor Contoh', 'simulasi@example.invalid')",
                $report
            );
        }
        query(
            "INSERT INTO officers (username, password_hash) VALUES ('petugas-demo', ?) ON DUPLICATE KEY UPDATE id=id",
            [password_hash('PaguyanganDemo!2026', PASSWORD_DEFAULT)]
        );
        db()->commit();
    } catch (Throwable $error) {
        db()->rollBack();
        throw $error;
    }
}
