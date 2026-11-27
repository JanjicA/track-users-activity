<?php

declare(strict_types=1);

final class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, email, role FROM users WHERE id = ?'
        );
        $statement->execute([$id]);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, email, password, role FROM users WHERE email = ?'
        );
        $statement->execute([$email]);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function create(string $email, string $passwordHash): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (email, password, role) VALUES (?, ?, ?)'
        );
        $statement->execute([$email, $passwordHash, 'user']);
    }

    public function getAll(): array
    {
        $statement = $this->pdo->query(
            'SELECT id, email, role FROM users ORDER BY email'
        );

        return $statement->fetchAll();
    }
}
