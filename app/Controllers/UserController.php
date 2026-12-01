<?php

namespace App\Controllers;

use App\Models\User;

class UserController
{
    public function index(): void
    {
        $users = (new User())->all();

        view('users/index', ['users'=>$users]);
    }

    public function create(): void
{
    require BASE_PATH . '/app/Views/users/create.php';
}

public function store(): void
{
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        exit('Invalid input. Password must be at least 8 characters.');
    }

    $userModel = new User();

    try {
        $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    } catch (\PDOException $e) {
        exit('Could not create user. Email may already exist.');
    }

    redirect('/users');
}

public function show(string $id, int $i): void
{
    echo "User ID: " . e($id) . e($i);
}

    
}