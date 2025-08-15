<?php
namespace FilmKeeper\Controllers;

use FilmKeeper\Core\Database;
use FilmKeeper\Models\User;

class AuthController
{
    public function register(string $email, string $password)
    {
        $db = (new Database())->getConnection();
        $userModel = new User($db);

        if ($userModel->findByEmail($email)) {
            return "A user with this email already exists.";
        }

        if ($userModel->create($email, $password)) {
            return "Registration successful!";
        }

        return "Error during registration.";
    }

    public function login(string $email, string $password)
    {
        session_start();
        $db = (new Database())->getConnection();
        $userModel = new User($db);

        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return "Incorrect email or password.";
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];

        return "Login is successful!";
    }
}

