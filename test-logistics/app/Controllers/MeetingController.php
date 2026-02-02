<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ValidationException;
use App\Models\Company;
use App\Models\Meeting;
use App\Requests\CreateMeetingRequest;

final class MeetingController extends Controller
{
    public function showCreate(array $params = []): void
    {
        $this->requireAuth();
        $companies = Company::all();
        $companyId = (int)($_GET['company_id'] ?? 0);
        $this->render('meetings/create', ['companies' => $companies, 'companyId' => $companyId]);
    }

    public function create(array $params = []): void
    {
        $this->requireAuth();

        try {
            $dto = (new CreateMeetingRequest($_POST))->toDto();
        } catch (ValidationException $e) {
            $companyId = (int)($_POST['company_id'] ?? 0);
            $this->setFlash(implode("\n", $e->errors()));
            $this->redirect('/meetings/create' . ($companyId > 0 ? ('?company_id=' . $companyId) : ''));
        }

        if (!Company::findById($dto->companyId)) {
            $this->setFlash('Компания не найдена');
            $this->redirect('/meetings/create');
        }

        Meeting::create([
            'company_id' => $dto->companyId,
            'title' => $dto->title,
            'scheduled_at' => $dto->scheduledAt->format('Y-m-d H:i:s'),
            'status' => 'scheduled',
            'type' => $dto->type,
            'employee_name' => $dto->employeeName,
            'details' => $dto->details,
        ]);

        $this->redirect('/companies/' . $dto->companyId);
    }

    public function cancel(array $params = []): void
    {
        $this->requireAuth();

        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        $meeting = Meeting::findById($id);
        if (!$meeting) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        Meeting::updateStatus($id, 'canceled');
        $this->redirect('/companies/' . $meeting->getCompanyId());
    }

    public function complete(array $params = []): void
    {
        $this->requireAuth();

        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        $meeting = Meeting::findById($id);
        if (!$meeting) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        Meeting::updateStatus($id, 'passed');
        $this->redirect('/companies/' . $meeting->getCompanyId());
    }
}
