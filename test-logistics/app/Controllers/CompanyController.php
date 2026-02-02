<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\ValidationException;
use App\Models\Company;
use App\Models\Meeting;
use App\Requests\CreateCompanyRequest;

final class CompanyController extends Controller
{
    public function index(array $params = []): void
    {
        $this->requireAuth();
        $companies = Company::all();
        $this->render('companies/index', ['companies' => $companies]);
    }

    public function showCreate(array $params = []): void
    {
        $this->requireAuth();
        $this->render('companies/create');
    }

    public function create(array $params = []): void
    {
        $this->requireAuth();

        try {
            $dto = (new CreateCompanyRequest($_POST))->toDto();
        } catch (ValidationException $e) {
            $this->setFlash(implode("\n", $e->errors()));
            $this->redirect('/companies/create');
        }

        $id = Company::create([
            'name' => $dto->name,
            'address' => $dto->address,
            'phone' => $dto->phone,
            'email' => $dto->email,
            'category' => $dto->category,
        ]);

        $this->redirect('/companies/' . $id);
    }

    public function show(array $params = []): void
    {
        $this->requireAuth();

        $id = (int)($params['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        $company = Company::findById($id);
        if (!$company) {
            http_response_code(404);
            echo 'Not Found';
            return;
        }

        $meetings = Meeting::findByCompanyId($id);

        $this->render('companies/show', [
            'company' => $company,
            'meetings' => $meetings,
        ]);
    }
}
