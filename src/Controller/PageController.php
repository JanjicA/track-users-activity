<?php

declare(strict_types=1);


final class PageController
{
    public function __construct(private AuthService $auth, private ActivityRepository $activities)
    {
    }

    public function buyCow(): void
    {
        $user = $this->auth->currentUser();
        if ($user === null) {
            header('Location: /login');
            exit;
        }

        $this->activities->create((int) $user['id'], ActionType::ButtonClick, 'buy-cow');

        $_SESSION['thanks'] = 'thankYou';
        header('Location: /');
        exit;
    }

    public function download(): void
    {   
        $user = $this->auth->currentUser();
        if ($user === null) {
            header('Location: /login');
            exit;
        }

        $this->activities->create((int) $user['id'], ActionType::ButtonClick, 'download');

        $file = dirname(__DIR__, 2) . '/storage/downloads/sample.exe';

        if(!is_file($file) || !is_readable($file)) {
            http_response_code(404);
            exit('File not found');
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="sample.exe"');
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');

        readfile($file);
        exit;
    }
}