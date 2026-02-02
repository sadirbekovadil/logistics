<?php
/**
 * @var \App\Entities\CompanyEntity $company
 * @var \App\Entities\MeetingEntity[] $meetings
 */
?>

<div class="d-flex align-items-start justify-content-between gap-3 mb-3">
    <div>
        <h2 class="h4 mb-1"><?= htmlspecialchars($company->getName()) ?></h2>
        <div class="text-secondary small">ID: <?= (int)$company->getId() ?> · Создано: <?= htmlspecialchars($company->getCreatedAt()->format('Y-m-d H:i:s')) ?></div>
    </div>
    <div>
        <a class="btn btn-primary btn-sm" href="/meetings/create?company_id=<?= (int)$company->getId() ?>">Добавить встречу</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Категория</div>
                <div><?= htmlspecialchars($company->getCategory()) ?></div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Телефон</div>
                <div><?= htmlspecialchars($company->getPhone()) ?></div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Адрес</div>
                <div><?= htmlspecialchars($company->getAddress()) ?></div>
            </div>
            <div class="col-12 col-md-6">
                <div class="text-secondary small">Email</div>
                <div><?= htmlspecialchars($company->getEmail()) ?></div>
            </div>
        </div>
    </div>
</div>

<h3 class="h5 mb-3">Встречи</h3>

<?php if (empty($meetings)): ?>
    <div class="alert alert-secondary mb-0">Пока нет встреч.</div>
<?php else: ?>
    <div class="vstack gap-3">
        <?php foreach ($meetings as $meeting): ?>
            <?php
            $statusLabel = [
                'scheduled' => 'Запланировано',
                'passed' => 'Пройдено',
                'in_progress' => 'В процессе',
                'canceled' => 'Отменено',
            ][$meeting->getStatus()] ?? $meeting->getStatus();

            $statusClass = [
                'scheduled' => 'text-bg-primary',
                'passed' => 'text-bg-success',
                'in_progress' => 'text-bg-warning',
                'canceled' => 'text-bg-danger',
            ][$meeting->getStatus()] ?? 'text-bg-secondary';

            $typeLabel = [
                'call' => 'Звонок',
                'meeting' => 'Встреча',
            ][$meeting->getType()] ?? $meeting->getType();
            ?>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div>
                            <div class="fw-semibold"><?= htmlspecialchars($meeting->getTitle()) ?></div>
                            <div class="text-secondary small"><?= htmlspecialchars($meeting->getScheduledAt()->format('Y-m-d H:i:s')) ?></div>
                        </div>
                        <div class="text-end">
                            <span class="badge <?= htmlspecialchars($statusClass) ?>"><?= htmlspecialchars($statusLabel) ?></span>
                            <span class="badge text-bg-light border"><?= htmlspecialchars($typeLabel) ?></span>
                        </div>
                    </div>

                    <?php if (!in_array($meeting->getStatus(), ['passed', 'canceled'], true)): ?>
                        <div class="mt-3 d-flex gap-2">
                            <?php if ($meeting->getStatus() === 'in_progress'): ?>
                                <form method="post" action="/meetings/<?= (int)$meeting->getId() ?>/complete" class="mb-0">
                                    <button type="submit" class="btn btn-success btn-sm">Завершить</button>
                                </form>
                            <?php endif; ?>
                            <form method="post" action="/meetings/<?= (int)$meeting->getId() ?>/cancel" class="mb-0">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Отменить</button>
                            </form>
                        </div>
                    <?php endif; ?>

                    <div class="mt-3">
                        <div class="text-secondary small">Сотрудник</div>
                        <div><?= htmlspecialchars($meeting->getEmployeeName()) ?></div>
                    </div>

                    <div class="mt-3">
                        <div class="text-secondary small">Детали</div>
                        <div style="white-space: pre-wrap;"><?= htmlspecialchars($meeting->getDetails()) ?></div>
                    </div>

                    <div class="mt-3 text-secondary small">
                        Создано: <?= htmlspecialchars($meeting->getCreatedAt()->format('Y-m-d H:i:s')) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
