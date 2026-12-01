<?php

namespace App\Models;

class User extends Model
{
    public function all(): array
    {
        $query = $this->db->prepare("SELECT * FROM users");
        $query->execute();
        return $query->fetchAll();
    }

    public function find(int $id): array|false
    {
        $query = $this->db->prepare(
            "SELECT * FROM users WHERE id = :id"
        );

        $query->execute([
            'id' => $id
        ]);

        return $query->fetch();
    }


    public function create(array $data): bool
{
    $query = $this->db->prepare("
        INSERT INTO users (name, email, password)
        VALUES (:name, :email, :password)
    ");

    return $query->execute([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => $data['password'],
    ]);
}
}