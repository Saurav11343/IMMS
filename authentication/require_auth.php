<?php
declare(strict_types=1);

require_once __DIR__ . '/session.php';

if (!isset($_SESSION['role_id'])) {
    header('Location: /users/welcome.php');
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
