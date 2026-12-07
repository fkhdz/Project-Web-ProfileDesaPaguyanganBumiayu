<?php
declare(strict_types=1);

const REPORT_CATEGORIES = ['jalan' => 'Jalan', 'jembatan' => 'Jembatan / Drainase', 'lampu' => 'Penerangan Jalan', 'fasilitas' => 'Fasilitas Umum / Lainnya'];
const REPORT_URGENCIES = ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'];
const REPORT_STATUSES = ['menunggu' => 'Menunggu Verifikasi', 'diproses' => 'Sedang Diproses', 'selesai' => 'Selesai'];
const REPORT_NEXT_STATUS = ['menunggu' => 'diproses', 'diproses' => 'selesai'];
const REPORT_FIELDS = ['title', 'category', 'location', 'rt', 'rw', 'urgency', 'description', 'reporter_name', 'contact'];
const REPORT_PHOTO_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

function reportsPage(): void
{
    $staff = input($_GET, 'p') === 'petugas-laporan';
    $category = validChoice(input($_GET, 'kategori'), REPORT_CATEGORIES);
    $status = validChoice(input($_GET, 'status'), REPORT_STATUSES);
    $stats = query(
        "SELECT COUNT(*) AS total, SUM(status = 'diproses') AS processing, SUM(status = 'selesai') AS resolved FROM reports"
    )->fetch();
    $where = "WHERE (? = '' OR category = ?) AND (? = '' OR status = ?)";
    $params = [$category, $category, $status, $status];
    $total = (int) query("SELECT COUNT(*) FROM reports $where", $params)->fetchColumn();
    $lastPage = max(1, (int) ceil($total / 12));
    $page = min($lastPage, pageNumber());
    $offset = ($page - 1) * 12;
    $columns = 'id, category, rt, rw, urgency, status, public_title, follow_up, created_at';
    if ($staff) {
        $columns .= ', title, location';
    }
    $reports = query("SELECT $columns FROM reports $where ORDER BY id DESC LIMIT 12 OFFSET $offset", $params)->fetchAll();
    render('reports', compact('staff', 'reports', 'category', 'status', 'stats', 'page', 'lastPage') +
        ['title' => $staff ? 'Kelola laporan' : 'Lapor Infrastruktur']);
}

function reportForm(): void
{
    $values = array_fill_keys(REPORT_FIELDS, '');
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $values = readForm(REPORT_FIELDS);
        $errors = validateReport($values);
        [$mime, $photo] = reportUpload($_FILES['photo'] ?? [], $errors);
        if (!$errors) {
            query(
                'INSERT INTO reports (title, category, location, rt, rw, urgency, description, reporter_name, contact, photo_mime, photo_data)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [...array_values($values), $mime, $photo]
            );
            $id = (int) db()->lastInsertId();
            flash('success', 'Laporan ' . reportCode($id) . ' terkirim. Status awal: Menunggu Verifikasi.');
            redirect('laporan', [], 'laporan-' . $id);
        }
        http_response_code(422);
    }
    render('report-form', compact('values', 'errors') + ['title' => 'Buat laporan']);
}

function validateReport(array &$values): array
{
    $errors = [];
    foreach (['title' => [4,120], 'location' => [4,180], 'description' => [10,1500], 'reporter_name' => [0,120]] as $field => [$min, $max]) {
        $length = mb_strlen($values[$field]);
        if ($length < $min || $length > $max) {
            $errors[$field] = $min ? "Isi dengan {$min}–{$max} karakter." : "Maksimal $max karakter.";
        }
    }
    foreach (['category' => REPORT_CATEGORIES, 'urgency' => REPORT_URGENCIES] as $field => $choices) {
        if (!validChoice($values[$field], $choices)) {
            $errors[$field] = 'Pilih salah satu opsi yang tersedia.';
        }
    }
    foreach (['rt', 'rw'] as $field) {
        $normalized = rtRw($values[$field]);
        if ($normalized === '') {
            $errors[$field] = strtoupper($field) . ' harus berupa angka 1–999.';
        } else {
            $values[$field] = $normalized;
        }
    }
    if (mb_strlen($values['contact']) > 100 ||
        (!phoneValid($values['contact']) && !filter_var($values['contact'], FILTER_VALIDATE_EMAIL))) {
        $errors['contact'] = 'Masukkan nomor telepon, WhatsApp, atau alamat email yang valid.';
    }
    return $errors;
}

function reportUpload(array $file, array &$errors): array
{
    if (!$file || ($file['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if (($file['error'] ?? null) !== UPLOAD_ERR_OK ||
        !is_int($file['size'] ?? null) || $file['size'] <= 0 || $file['size'] > 2 * 1024 * 1024 ||
        !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
        $errors['photo'] = 'Foto harus berupa JPEG, PNG, atau WebP dengan ukuran maksimal 2 MB.';
        return [null, null];
    }
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $dimensions = @getimagesize($file['tmp_name']);
    if (!in_array($type, REPORT_PHOTO_TYPES, true) || !$dimensions || ($dimensions['mime'] ?? '') !== $type ||
        $dimensions[0] > 8000 || $dimensions[1] > 8000) {
        $errors['photo'] = 'Gunakan foto JPEG, PNG, atau WebP yang valid, maksimal 8.000 piksel per sisi.';
        return [null, null];
    }
    $bytes = file_get_contents($file['tmp_name']);
    if ($bytes === false) {
        $errors['photo'] = 'Foto gagal dibaca. Silakan pilih ulang.';
        return [null, null];
    }
    return [$type, $bytes];
}

function editReport(): void
{
    $id = pageId();
    $report = query(
        'SELECT id, title, category, location, rt, rw, urgency, description, reporter_name, contact,
         photo_mime, status, public_title, follow_up, created_at, updated_at FROM reports WHERE id = ?',
        [$id]
    )->fetch();
    if (!$report) {
        notFound();
    }
    $errors = [];
    $values = array_intersect_key($report, array_flip(['status', 'public_title', 'follow_up']));
    $allowedStatuses = array_intersect_key(
        REPORT_STATUSES,
        array_flip([$report['status'], REPORT_NEXT_STATUS[$report['status']] ?? ''])
    );
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $values = readForm(['status', 'public_title', 'follow_up']);
        if (!validChoice($values['status'], $allowedStatuses)) {
            $errors['status'] = 'Pilih status saat ini atau tahap berikutnya.';
        }
        foreach (['public_title' => 120, 'follow_up' => 800] as $field => $limit) {
            if (mb_strlen($values[$field]) > $limit) {
                $errors[$field] = "Maksimal $limit karakter.";
            }
        }
        if (input($_POST, 'previous_status') !== $report['status'] ||
            input($_POST, 'previous_update') !== $report['updated_at']) {
            flash('error', 'Laporan sudah diperbarui petugas lain. Periksa status dan catatan terbaru.');
            redirect('petugas-detail-laporan', ['id' => $id]);
        }
        if (!$errors) {
            $update = query(
                'UPDATE reports SET status=?, public_title=?, follow_up=?, updated_by=?, updated_at=GREATEST(NOW(), updated_at + INTERVAL 1 SECOND)
                 WHERE id=? AND status=? AND updated_at=?',
                [...array_values($values), $_SESSION['officer'], $id, $report['status'], $report['updated_at']]
            );
            if (!$update->rowCount()) {
                flash('error', 'Laporan sudah diperbarui petugas lain. Periksa status dan catatan terbaru.');
            } else {
                flash('success', 'Status dan catatan tindak lanjut tersimpan.');
            }
            redirect('petugas-detail-laporan', ['id' => $id]);
        }
        http_response_code(422);
    }
    render('report-detail', compact('report', 'allowedStatuses', 'values', 'errors') + ['title' => 'Detail laporan']);
}

function reportPhoto(): void
{
    $photo = query('SELECT photo_mime, photo_data FROM reports WHERE id=?', [pageId()])->fetch();
    if (!$photo || !in_array($photo['photo_mime'], REPORT_PHOTO_TYPES, true) || !$photo['photo_data']) {
        notFound();
    }
    header('Content-Type: ' . $photo['photo_mime']);
    header('Cache-Control: no-store, private');
    echo $photo['photo_data'];
}
