<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ValidationException;
use App\Models\User;
use App\Requests\LoginRequest;
use App\Requests\RegisterRequest;

final class AuthController extends Controller
{
    public function showLogin(array $params = []): void
    {
        $this->render('auth/login');
    }

    public function login(array $params = []): void
    {
        try {
            $dto = (new LoginRequest($_POST))->toDto();
        } catch (ValidationException $e) {
            $this->setFlash(implode("\n", $e->errors()));
            $this->redirect('/login');
        }

        $user = User::findByEmail($dto->email);
        if (!$user || !password_verify($dto->password, (string)$user->getPasswordHash())) {
            $this->setFlash('Неверный email или пароль');
            $this->redirect('/login');
        }

        $_SESSION['user'] = [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'full_name' => $user->getFullName(),
        ];

        $this->redirect('/');
    }

    public function showRegister(array $params = []): void
    {
        $this->render('auth/register');
    }

    public function register(array $params = []): void
    {
        try {
            $dto = (new RegisterRequest($_POST))->toDto();
        } catch (ValidationException $e) {
            $this->setFlash(implode("\n", $e->errors()));
            $this->redirect('/register');
        }

        if (User::findByEmail($dto->email)) {
            $this->setFlash('Пользователь с таким email уже существует');
            $this->redirect('/register');
        }

        $hash = password_hash($dto->password, PASSWORD_DEFAULT);
        $id = User::create($dto->email, $dto->fullName, $hash);

        $_SESSION['user'] = [
            'id' => $id,
            'email' => $dto->email,
            'full_name' => $dto->fullName,
        ];

        $this->redirect('/');
    }

    public function logout(array $params = []): void
    {
        unset($_SESSION['user']);
        $this->redirect('/login');
    }
}
