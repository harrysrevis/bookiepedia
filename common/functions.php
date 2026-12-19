<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
    ]);
}

const MEMBER_ROLE = 1;
const LIBRARIAN_ROLE = 2;

const MEMBER_PASS = 'MEMB2026';
const LIBR_PASS = 'LIBR2026';

function escape_html($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function post_value($key)
{
    if (isset($_POST[$key]) && is_string($_POST[$key])) {
        return $_POST[$key];
    }

    return '';
}

function redirect($page)
{
    header('Location: ' . $page);
    exit;
}

function require_login($roles = [MEMBER_ROLE, LIBRARIAN_ROLE])
{
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id'])) {
        redirect('./login');
    }

    if (!in_array($_SESSION['role_id'], $roles, true)) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function check_csrf()
{
    if (!hash_equals(csrf_token(), post_value('csrf_token'))) {
        http_response_code(403);
        exit('Forbidden Action');
    }
}
