<?php

namespace App\Services;

use App\Contracts\EmployeeRepositoryInterface;
use App\Domain\Employee\Email;
use App\Domain\Employee\Employee;
use App\Domain\Employee\Phone;
use App\Dtos\EmployeeDto;

class EmployeeService
{
    public function __construct(private readonly EmployeeRepositoryInterface $employeeRepository) {}

    public function index()
    {
        return $this->employeeRepository->index();
    }

    public function create(EmployeeDto $data)
    {
        return $this->employeeRepository->create(new Employee(
            null,
            $data->firstName,
            $data->lastName,
            $data->employeeNo,
            new Phone($data->phone),
            new Email($data->email),
            $data->designation,
            $data->department
        ));
    }

    public function update(int $id, EmployeeDto $data)
    {
        $employee = $this->employeeRepository->findById($id);

        $this->employeeRepository->update(new Employee(
            $employee->id,
            $data->firstName,
            $data->lastName,
            $data->employeeNo,
            new Phone($data->phone),
            new Email($data->email),
            $data->designation,
            $data->department
        ));
    }

    public function delete(int $id)
    {
        $this->employeeRepository->delete($id);
    }
}
