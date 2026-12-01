<?php

namespace App\Models;

class Session extends Model
{
    public function create(int $userId, int $days = 7): string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$days} days"));

        $query = $this->db->prepare("
            INSERT INTO sessions (user_id, token, expires_at)
            VALUES (:user_id, :token, :expires_at)
        ");

        $query->execute([
            'user_id' => $userId,
            'token' => $tokenHash,
            'expires_at' => $expiresAt,
        ]);

        return $token;
    }

    public function findValid(string $token): array|false
    {
        $tokenHash = hash('sha256', $token);

        $query = $this->db->prepare("
            SELECT sessions.*, users.id AS user_id, users.email, users.fullname
            FROM sessions
            INNER JOIN users ON users.id = sessions.user_id
            WHERE sessions.token = :token
            AND sessions.expires_at > NOW()
            LIMIT 1
        ");

        $query->execute([
            'token' => $tokenHash,
        ]);

        return $query->fetch();
    }

    public function findValidHash(string $tokenHash): array|false
{
    $query = $this->db->prepare("
        SELECT sessions.id, sessions.user_id
        FROM sessions
        INNER JOIN users ON users.id = sessions.user_id
        WHERE sessions.token = :token
        AND sessions.expires_at > NOW()
        LIMIT 1
    ");

    $query->execute([
        'token' => $tokenHash,
    ]);

    return $query->fetch();
}

    public function delete(string $token): bool
    {
        $tokenHash = hash('sha256', $token);

        $query = $this->db->prepare("
            DELETE FROM sessions
            WHERE token = :token
        ");

        return $query->execute([
            'token' => $tokenHash,
        ]);
    }

    public function deleteExpired(): bool
    {
        $query = $this->db->prepare("
            DELETE FROM sessions
            WHERE expires_at <= NOW()
        ");

        return $query->execute();
    }
}