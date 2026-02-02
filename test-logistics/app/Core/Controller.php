<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function render(string $view, array $params = []): void
    {
        $basePath = __DIR__ . '/../Views/';
        $viewFile = $basePath . $view . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found';
            return;
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $currentUser = $_SESSION['user'] ?? null;

        extract($params, EXTR_SKIP);

        require $basePath . 'layout.php';
    }

    protected function redirect(string $path): void
    {
        $baseUrl = (string)($this->config['app']['base_url'] ?? '');
        header('Location: ' . $baseUrl . $path);
        exit;
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/login');
        }
    }

    protected function setFlash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }
}
