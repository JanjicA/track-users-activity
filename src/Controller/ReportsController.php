<?php

declare(strict_types=1);


final class ReportsController
{
    public function __construct(private AuthService $auth, private ActivityRepository $activities)
    {
    }

    public function adminReports(): array
    {

        $user = $this->auth->currentUser();
        if ($user === null) {
            header('Location: /login');
            exit;
        }

        $result = $this->activities->countsByDay();

        return [
            'ok' => true,
            'error' => null,
            'result' => $result,
        ];
    }
}