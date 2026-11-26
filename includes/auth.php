<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function wajib_login()
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function wajib_admin()
{
    wajib_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('403 - Anda tidak memiliki izin mengakses halaman ini.');
    }
}

function is_admin()
{
    return ($_SESSION['role'] ?? '') === 'admin';
}

function user_id_login()
{
    return (int)($_SESSION['user_id'] ?? 0);
}
