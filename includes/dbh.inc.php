<?php

declare(strict_types=1);

try {

    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3307;dbname=BBMS;charset=utf8",
        "root",
        ""
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}