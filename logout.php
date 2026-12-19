<?php

require_once './common/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit();
}

check_csrf();

$_SESSION = [];
session_regenerate_id(true);

redirect('./');