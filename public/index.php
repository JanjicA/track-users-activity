<?php

declare(strict_types=1);

/*
 * Note
 *
 * Small project, so every page and action lives in this one file. It is faster
 * to build this way. On a larger project I would add routing to keep it clearer.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$publicFile = __DIR__ . $path;

if ($path !== '/' && is_file($publicFile)) {
    return false;
}

require dirname(__DIR__) . '/src/bootstrap.php';

// Array of endpoints
$pages = [
    '/' => dirname(__DIR__) . '/views/pages/home.php',
    '/page-a' => dirname(__DIR__) . '/views/pages/page-a.php',
    '/page-b' => dirname(__DIR__) . '/views/pages/page-b.php',
    '/login' => dirname(__DIR__) . '/views/auth/login.php',
    '/register' => dirname(__DIR__) . '/views/auth/register.php',
    '/admin/reports' => dirname(__DIR__) . '/views/admin/reports.php',
    '/admin/stats' => dirname(__DIR__) . '/views/admin/stats.php',
];

if (isset($pages[$path])) {
    $content = $pages[$path];
} elseif ($path !== '/logout' && $path !== '/download' && $path !== '/buy-cow') {
    http_response_code(404);
    $content = dirname(__DIR__) . '/views/errors/404.php';
}

// CSRF token handling
$csrfError = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $csrfError = !Csrf::check($_POST['_csrf'] ?? null);
}

$registerError = null;
$loginError = null;

$activities = new ActivityRepository($pdo);
$auth = new AuthService(new UserRepository($pdo), $activities);

// Register endpoint
if ($path === '/register' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !$csrfError) {
    $authController = new AuthController($auth);
    $result = $authController->register($_POST);

    if ($result['redirect'] !== null) {
        header('Location: ' . $result['redirect']);
        exit;
    }

    $registerError = $result['error'];
}

// Login endpoint
if ($path === '/login' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !$csrfError) {
    $authController = new AuthController($auth);
    $result = $authController->login($_POST);

    if ($result['redirect'] !== null) {
        header('Location: ' . $result['redirect']);
        exit;
    }

    $loginError = $result['error'];
}

// Public paths
$publicPaths = ['/login', '/register'];

// Admin paths
$adminPaths = ['/admin/reports', '/admin/stats'];

// Current user
$currentUser = $auth->currentUser();
$welcomeEmail = $currentUser['email'] ?? '';

// Admin access check
if ($currentUser !== null && in_array($path, $adminPaths, true) && $currentUser['role'] !== 'admin') {
    $content = dirname(__DIR__) . '/views/errors/403.php';
}

// Public access check
if (isset($pages[$path]) && !in_array($path, $publicPaths, true) && $currentUser === null) {
    header('Location: /login');
    exit;
}

// View page action
if (in_array($path, ['/page-a', '/page-b'], true) && $currentUser !== null) {
    $activities->create((int) $currentUser['id'], ActionType::ViewPage, trim($path, '/'));
}

// Download action
if ($path === '/download' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $pageController = new PageController($auth, $activities);
    $pageController->download();
}

// Buy cow action
if ($path === '/buy-cow' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $pageController = new PageController($auth, $activities);
    $pageController->buyCow();
}

// Admin stats action
if ($path === '/admin/stats' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $userId = null;
    if (isset($_GET['user']) && $_GET['user'] !== '') {
        $userId = (int) $_GET['user'];
    }
    $action = ActionType::tryFrom((string) ($_GET['action'] ?? ''));
    $rawDate = (string) ($_GET['date'] ?? '');
    $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $rawDate);
    $date = $parsedDate !== false && $parsedDate->format('Y-m-d') === $rawDate ? $rawDate : null;

    $statisticsController = new StatisticsController($auth, $activities);
    $result = $statisticsController->adminStatistics($userId, $action, $date)['result'];

    $users = (new UserRepository($pdo))->getAll();
    $actions = (new ActivityRepository($pdo))->getAllActions();
}

// Admin reports action
if ($path === '/admin/reports' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && ($currentUser['role'] ?? '') === 'admin') {
    $reportsController = new ReportsController($auth, $activities);
    $reportRows = $reportsController->adminReports()['result'];
}

// Logout action
if ($path === '/logout' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $authController = new AuthController($auth);
    $result = $authController->logout();

    if ($result['redirect'] !== null) {
        header('Location: ' . $result['redirect']);
        exit;
    }
}

// Thanks message
$thanks = $_SESSION['thanks'] ?? '';
unset($_SESSION['thanks']);

require dirname(__DIR__) . '/views/layouts/app.php';
