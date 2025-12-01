<?php

namespace App\Contracts;

use App\Domain\Employee\Employee as DomainEmployee;
use App\Models\Employee;

interface EmployeeRepositoryInterface
{
    public function index();

    public function create(DomainEmployee $employee): Employee;

    public function update(DomainEmployee $employee);

    public function findById(int $id): Employee;

    public function delete(int $id);
}
