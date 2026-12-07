<?php
declare(strict_types=1);

function loginPage(): void
{
    if (isset($_SESSION['officer'])) {
        redirect('petugas-penduduk');
    }
    $username = '';
    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = input($_POST, 'username');
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        if (!preg_match('/^[A-Za-z0-9_.-]{3,64}$/D', $username) || $password === '' || strlen($password) > 72) {
            $errors['login'] = 'Isi nama pengguna dan kata sandi yang valid.';
        } else {
            $address = hash('sha256', (string) ($_SERVER['REMOTE_ADDR'] ?? 'local'));
            $limit = query(
                'SELECT attempts FROM login_limits WHERE address_hash=? AND window_start > NOW() - INTERVAL 15 MINUTE',
                [$address]
            )->fetchColumn();
            if ((int) $limit >= 10) {
                http_response_code(429);
                $errors['login'] = 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.';
            } else {
                $officer = query('SELECT id, password_hash FROM officers WHERE username=?', [$username])->fetch();
                $verified = password_verify($password, $officer['password_hash'] ?? '$2y$10$H5bnwwPaBSwyfTANqf3z3.2jSTJxhRgyurOJjzGoyu.Josq38CEsW');
                if ($officer && $verified) {
                    query('DELETE FROM login_limits WHERE address_hash=?', [$address]);
                    session_regenerate_id(true);
                    $_SESSION = ['officer' => (int) $officer['id'], 'last_seen' => time()];
                    flash('success', 'Anda masuk sebagai petugas.');
                    redirect('petugas-penduduk');
                }

                query(
                    'INSERT INTO login_limits (address_hash, attempts, window_start) VALUES (?, 1, NOW())
                     ON DUPLICATE KEY UPDATE attempts=IF(window_start <= NOW() - INTERVAL 15 MINUTE, 1, attempts+1),
                     window_start=IF(window_start <= NOW() - INTERVAL 15 MINUTE, NOW(), window_start)',
                    [$address]
                );
                $errors['login'] = 'Nama pengguna atau kata sandi tidak sesuai.';
            }
        }
        if (http_response_code() !== 429) {
            http_response_code(422);
        }
    }
    render('login', compact('username', 'errors') + ['title' => 'Masuk petugas']);
}

function logout(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
    flash('success', 'Anda telah keluar dari area petugas.');
    redirect('home');
}
