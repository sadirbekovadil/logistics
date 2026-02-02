<?php
/** @var \App\Entities\CompanyEntity[] $companies */
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <h2 class="h4 mb-0">Компании</h2>
    <a class="btn btn-primary btn-sm" href="/companies/create">Добавить компанию</a>
</div>

<?php if (empty($companies)): ?>
    <div class="alert alert-secondary mb-0">
        Пока нет компаний.
        <a href="/companies/create" class="alert-link">Добавить</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
            <tr>
                <th style="width: 80px;">ID</th>
                <th>Название</th>
                <th>Категория</th>
                <th style="width: 180px;">Создано</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($companies as $company): ?>
                <tr>
                    <td><?= (int)$company->getId() ?></td>
                    <td><a href="/companies/<?= (int)$company->getId() ?>"><?= htmlspecialchars($company->getName()) ?></a></td>
                    <td><?= htmlspecialchars($company->getCategory()) ?></td>
                    <td><?= htmlspecialchars($company->getCreatedAt()->format('Y-m-d H:i:s')) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
