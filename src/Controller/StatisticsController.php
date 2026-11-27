<?php

declare(strict_types=1);


final class StatisticsController
{
    public function __construct(private AuthService $auth, private ActivityRepository $activities)
    {
    }

    public function adminStatistics(?int $userId = null, ?ActionType $action = null, ?string $date = null): array
    {

        $user = $this->auth->currentUser();
        if ($user === null) {
            header('Location: /login');
            exit;
        }

        if ($user['role'] !== 'admin') {
            return [
                'ok' => false,
                'redirect' => '/',
            ];
        }

        return [
            'ok' => true,
            'error' => null,
            'result' => $this->activities->getAll($userId, $action, $date),
        ];
    }
}