<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli('localhost', 'root', '', 'cn5006');
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    http_response_code(503);
    exit('η Βάση Δεδομένων δεν είναι διαθέσιμη. Παρακαλούμε δοκιμάστε αργότερα.');
}
