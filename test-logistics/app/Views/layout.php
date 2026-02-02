<?php
/**
 * @var string $viewFile
 * @var string|null $flash
 * @var array|null $currentUser
 */
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">CRM</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if ($currentUser): ?>
                    <li class="nav-item"><a class="nav-link" href="/">Компании</a></li>
                    <li class="nav-item"><a class="nav-link" href="/companies/create">Добавить компанию</a></li>
                    <li class="nav-item"><a class="nav-link" href="/meetings/create">Добавить встречу</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/login">Вход</a></li>
                    <li class="nav-item"><a class="nav-link" href="/register">Регистрация</a></li>
                <?php endif; ?>
            </ul>

            <?php if ($currentUser): ?>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-white-50 small">
                        <?= htmlspecialchars((string)$currentUser['full_name']) ?>
                    </div>
                    <form method="post" action="/logout" class="mb-0">
                        <button type="submit" class="btn btn-outline-light btn-sm">Выйти</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if ($flash): ?>
        <div class="alert alert-warning" role="alert"><?= htmlspecialchars((string)$flash) ?></div>
    <?php endif; ?>

    <?php require $viewFile; ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
