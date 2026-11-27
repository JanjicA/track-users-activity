<?php

declare(strict_types=1);

require __DIR__ . '/Env.php';
require __DIR__ . '/Database.php';
require __DIR__ . '/Csrf.php';
require __DIR__ . '/Enum/ActionType.php';
require __DIR__ . '/Repository/UserRepository.php';
require __DIR__ . '/Repository/ActivityRepository.php';
require __DIR__ . '/Service/AuthService.php';
require __DIR__ . '/Controller/AuthController.php';
require __DIR__ . '/Controller/PageController.php';
require __DIR__ . '/Controller/ReportsController.php';
require __DIR__ . '/Controller/StatisticsController.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

Env::load(dirname(__DIR__) . '/.env');

$pdo = Database::connect();