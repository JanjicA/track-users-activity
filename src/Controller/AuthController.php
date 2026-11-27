<?php

declare(strict_types=1);

final class AuthController
{
    public function __construct(private AuthService $auth)
    {
    }

    public function register(array $input): array
    {
        $result = $this->auth->register(
            (string) ($input['email'] ?? ''),
            (string) ($input['password'] ?? ''),
            (string) ($input['password_confirm'] ?? '')
        );

        if ($result['ok']) {
            return [
                'error' => null,
                'redirect' => '/login',
            ];
        }

        return [
            'error' => $result['error'],
            'redirect' => null,
        ];
    }

    public function login(array $input): array
    {
        $result = $this->auth->login(
            (string) ($input['email'] ?? ''),
            (string) ($input['password'] ?? '')
        );

        if ($result['ok']) {
            return [
                'error' => null,
                'redirect' => '/',
            ];
        }

        return [
            'error' => $result['error'],
            'redirect' => null,
        ];
    }

    public function logout(): array
    {
        $this->auth->logout();

            return [
                'redirect' => '/login',
            ];
    }
}
