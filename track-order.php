<?php
declare(strict_types=1);
require_once __DIR__ . '/config/app.php';
$queryString = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
header('Location: ' . BASE_URL . '/schools/track-order.php' . $queryString);
exit;
