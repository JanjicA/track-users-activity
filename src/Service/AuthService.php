<?php

declare(strict_types=1);

final class AuthService
{
    public function __construct(
        private UserRepository $users,
        private ActivityRepository $activities,
    ) {
    }

    public function register(string $email, string $password, string $confirm): array
    {
        $email = trim((string) $email);

        if ($email === '' || $password === '' || $confirm === '') {
            return $this->fail('All fields are required.', $email);
        }

        if ($password !== $confirm) {
            return $this->fail('Passwords do not match.', $email);
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->fail('Enter a valid email.', $email);
        }

        if ($this->users->findByEmail($email) !== null) {
            return $this->fail('An account with this email already exists.', $email);
        }

        $this->users->create($email, password_hash($password, PASSWORD_DEFAULT));

        $newUser = $this->users->findByEmail($email);
        $this->activities->create((int) $newUser['id'], ActionType::Registration);

        return [
            'ok' => true,
            'error' => null,
        ];
    }

    public function login(string $email, string $password): array
    {
        $email = trim((string) $email);

        if ($email === '' || $password === '') {
            return $this->fail('All fields are required.', $email);
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return $this->fail('Enter a valid email.', $email);
        }
        
        $user = $this->users->findByEmail($email);

        if ($user === null) {
            return $this->fail('User not found.', $email);
        }

        if (!password_verify($password, $user['password'])) {
            return $this->fail('Invalid email or password.', $email);
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $user['id'];

        $this->activities->create((int) $user['id'], ActionType::Login);

        return [
            'ok' => true,
            'error' => null,
        ];
    }

    public function currentUser(): ?array
    {
        if (!isset($_SESSION['user'])) {
            return null;
        }

        return $this->users->findById((int) $_SESSION['user']);
    }

    public function logout(): void
    {
        $user = $this->currentUser();

        if ($user !== null) {
            $this->activities->create((int) $user['id'], ActionType::Logout);
        }

        session_destroy();
    }

    private function fail(string $error, string $email): array
    {
        return [
            'ok' => false,
            'error' => $error,
        ];
    }
}
