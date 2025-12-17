<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$pdo = new PDO(
    'mysql:host=127.0.0.1;port=8889;dbname=auth;charset=utf8mb4;',
    'root',
    'root',
    [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

?>