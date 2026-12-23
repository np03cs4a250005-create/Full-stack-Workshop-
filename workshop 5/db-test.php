<?php
if (PHP_SAPI === 'cli-server') {
    require __DIR__ . '/config.php';

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
        echo 'Connected';
    } catch (PDOException $e) {
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Connection failed: ' . $e->getMessage();
    }
    exit;
}

require __DIR__ . '/connect.php';
echo 'Connected';
