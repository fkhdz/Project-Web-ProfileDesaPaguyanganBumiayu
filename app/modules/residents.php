<?php
declare(strict_types=1);

const GENDERS = ['L' => 'Laki-laki', 'P' => 'Perempuan'];
const RELATIONSHIPS = ['kepala' => 'Kepala keluarga', 'pasangan' => 'Pasangan', 'anak' => 'Anak', 'lainnya' => 'Anggota lainnya'];
const RESIDENCE_STATUSES = ['tetap' => 'Penduduk tetap', 'sementara' => 'Penduduk sementara'];
const RESIDENT_FIELDS = ['nik', 'name', 'family_no', 'gender', 'birth_date', 'rt', 'rw', 'relationship', 'residence_status', 'contact'];

function officialPopulationStats(): array|false
{
    $stats = query(
        'SELECT data_year, male + female AS residents, male, female, density_per_km2, rt_total, rw_total,
                publication_title, publication_url
         FROM official_population ORDER BY data_year DESC LIMIT 1'
    )->fetch();
    if ($stats === false) {
        return false;
    }

    try {
        $villages = query(
            "SELECT village_name, residents
             FROM official_village_population
             WHERE data_year = ? AND village_name <> 'Paguyangan'
             ORDER BY village_name",
            [$stats['data_year']]
        )->fetchAll();
    } catch (PDOException $error) {
        if ($error->getCode() !== '42S02') {
            throw $error;
        }
        // Existing installations can still show the official summary before setup is rerun.
        $villages = [];
    }

    if ($villages) {
        array_unshift($villages, ['village_name' => 'Paguyangan', 'residents' => $stats['residents']]);
    }

    $stats['villages'] = $villages;
    return $stats;
}

function populationPage(): void
{
    render('population', [
        'stats' => officialPopulationStats(),
        'title' => 'Kependudukan',
    ]);
}

function residentsPage(): void
{
    $search = mb_substr(input($_GET, 'q'), 0, 120);
    $rt = rtRw(input($_GET, 'rt'));
    $rw = rtRw(input($_GET, 'rw'));
    $archived = input($_GET, 'arsip') === '1';
    $where = $archived ? 'archived_at IS NOT NULL' : 'archived_at IS NULL';
    $params = [];
    if ($search !== '') {
        $pattern = containsPattern($search);
        $where .= " AND (name LIKE ? ESCAPE '!' OR nik LIKE ? ESCAPE '!' OR
            CONCAT(rt, '/', rw) LIKE ? ESCAPE '!' OR
            CONCAT(CAST(rt AS UNSIGNED), '/', CAST(rw AS UNSIGNED)) LIKE ? ESCAPE '!' OR rt = ? OR rw = ?)";
        array_push($params, $pattern, $pattern, $pattern, $pattern, rtRw($search), rtRw($search));
    }
    foreach (['rt' => $rt, 'rw' => $rw] as $column => $value) {
        if ($value !== '') {
            $where .= " AND $column = ?";
            $params[] = $value;
        }
    }

    $total = (int) query("SELECT COUNT(*) FROM residents WHERE $where", $params)->fetchColumn();
    $lastPage = max(1, (int) ceil($total / 20));
    $page = min(pageNumber(), $lastPage);
    $offset = ($page - 1) * 20;
    $residents = query(
        "SELECT id, nik, name, family_no, gender, rt, rw, residence_status
         FROM residents WHERE $where ORDER BY name, id LIMIT 20 OFFSET $offset",
        $params
    )->fetchAll();
    render('residents', compact('residents', 'total', 'search', 'rt', 'rw', 'archived', 'page', 'lastPage') + [
        'stats' => officialPopulationStats(),
        'title' => 'Kelola penduduk',
    ]);
}

function residentForm(): void
{
    $id = pageId();
    if (isset($_GET['id']) && !$id) {
        notFound();
    }
    $resident = $id ? query('SELECT * FROM residents WHERE id = ?', [$id])->fetch() : null;
    if ($id && !$resident) {
        notFound();
    }
    $values = $resident ?: array_fill_keys(RESIDENT_FIELDS, '');
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($resident['archived_at'])) {
            http_response_code(409);
            render('message', ['title' => 'Data berada di arsip', 'message' => 'Pulihkan data dari arsip sebelum mengubahnya.']);
            return;
        }
        $values = readForm(RESIDENT_FIELDS);
        $errors = validateResident($values);
        if (!$errors) {
            try {
                $params = array_values($values);
                if ($id) {
                    $updated = query(
                        'UPDATE residents SET nik=?, name=?, family_no=?, gender=?, birth_date=?, rt=?, rw=?, relationship=?,
                         residence_status=?, contact=? WHERE id=? AND archived_at IS NULL',
                        [...$params, $id]
                    );
                    if (!$updated->rowCount() && !query('SELECT id FROM residents WHERE id=? AND archived_at IS NULL', [$id])->fetch()) {
                        flash('error', 'Data telah diarsipkan. Pulihkan data sebelum mengubahnya.');
                        redirect('petugas-penduduk', ['arsip' => 1]);
                    }
                } else {
                    query(
                        'INSERT INTO residents (nik, name, family_no, gender, birth_date, rt, rw, relationship, residence_status, contact)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        $params
                    );
                }
                flash('success', $id ? 'Perubahan data penduduk tersimpan.' : 'Data penduduk baru tersimpan.');
                redirect('petugas-penduduk');
            } catch (PDOException $error) {
                if ((int) ($error->errorInfo[1] ?? 0) !== 1062) {
                    throw $error;
                }
                $errors['nik'] = 'NIK sudah terdaftar, termasuk pada data yang diarsipkan.';
            }
        }
        http_response_code(422);
    }
    render('resident-form', compact('id', 'values', 'errors', 'resident') + ['title' => $id ? 'Detail penduduk' : 'Tambah penduduk']);
}

function validateResident(array &$values): array
{
    $errors = [];
    foreach (['nik' => 'NIK', 'family_no' => 'No. KK'] as $field => $label) {
        if (!preg_match('/^[0-9]{16}$/D', $values[$field])) {
            $errors[$field] = "$label harus terdiri dari 16 digit.";
        }
    }
    if (mb_strlen($values['name']) < 2 || mb_strlen($values['name']) > 120) {
        $errors['name'] = 'Masukkan nama lengkap (2–120 karakter).';
    }
    $birth = $values['birth_date'];
    $parts = explode('-', $birth);
    if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $birth) ||
        !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]) ||
        $birth < '1900-01-01' || $birth > date('Y-m-d')) {
        $errors['birth_date'] = 'Pilih tanggal lahir yang valid dan tidak melebihi hari ini.';
    }
    foreach (['gender' => GENDERS, 'relationship' => RELATIONSHIPS, 'residence_status' => RESIDENCE_STATUSES] as $field => $options) {
        if (!validChoice($values[$field], $options)) {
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
    if (!phoneValid($values['contact'])) {
        $errors['contact'] = 'Masukkan nomor kontak yang valid (8–16 digit).';
    }
    return $errors;
}

function archiveResident(): void
{
    $id = pageId();
    $operation = input($_POST, 'action');
    if (!$id || !in_array($operation, ['arsip', 'pulihkan'], true)) {
        notFound();
    }
    if ($operation === 'pulihkan') {
        $result = query('UPDATE residents SET archived_at = NULL WHERE id = ? AND archived_at IS NOT NULL', [$id]);
        flash($result->rowCount() ? 'success' : 'info', $result->rowCount() ? 'Data penduduk dipulihkan.' : 'Data sudah aktif atau tidak ditemukan.');
        redirect('petugas-penduduk', ['arsip' => 1]);
    }
    $result = query('UPDATE residents SET archived_at = NOW() WHERE id = ? AND archived_at IS NULL', [$id]);
    flash($result->rowCount() ? 'success' : 'info', $result->rowCount() ? 'Data penduduk dipindahkan ke arsip.' : 'Data sudah diarsipkan atau tidak ditemukan.');
    redirect('petugas-penduduk');
}
