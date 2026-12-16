<?php
namespace App\Controllers;

use App\Models\UserModel;
use Flight;

class AuthController
{
    public function showLogin(): void
    {
        Flight::render('login');
    }

    public function login(): void
    {
        $data = Flight::request()->data;
        $login = is_string($data->login) ? $data->login : '';
        $password = is_string($data->password) ? $data->password : '';

        if ((new UserModel())->authenticate($login, $password)) {
            session_regenerate_id(true);
            $_SESSION['user'] = $login;
            Flight::redirect('/');
            return;
        }
        Flight::render('login', ['error' => 'Identifiants incorrects']);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        Flight::redirect('/login');
    }
}
