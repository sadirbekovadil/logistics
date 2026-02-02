<?php
/**
 * @var \App\Entities\CompanyEntity[] $companies
 * @var int $companyId
 */
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-3">Добавить встречу</h2>
                <form method="post" action="/meetings/create">
                    <div class="mb-3">
                        <label class="form-label">Компания</label>
                        <select name="company_id" class="form-select" required>
                            <option value="">-- Выберите компанию --</option>
                            <?php foreach ($companies as $c): ?>
                                <option value="<?= (int)$c->getId() ?>" <?= ((int)$companyId === (int)$c->getId()) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c->getName()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Название встречи</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Дата и время встречи</label>
                                <input type="datetime-local" name="scheduled_at" class="form-control" required min="<?= htmlspecialchars(date('Y-m-d\\TH:i')) ?>">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Тип встречи</label>
                                <select name="type" class="form-select" required>
                                    <option value="call">Звонок</option>
                                    <option value="meeting">Встреча</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Имя сотрудника</label>
                        <input type="text" name="employee_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Детали встречи</label>
                        <textarea name="details" class="form-control" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Сохранить</button>
                    <a class="btn btn-outline-secondary" href="/">Отмена</a>
                </form>
            </div>
        </div>
    </div>
</div>
