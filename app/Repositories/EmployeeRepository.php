<?php

namespace App\Repositories;

use App\Contracts\EmployeeRepositoryInterface;
use App\Domain\Employee\Employee as DomainEmployee;
use App\Models\Employee;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function __construct(private Employee $employee) {}

    public function index()
    {
        return $this->employee->paginate();
    }

    public function create(DomainEmployee $employee): Employee
    {
        return $this->employee->create([
            'first_name' => $employee->getFirstName(),
            'last_name' => $employee->getLastName(),
            'employee_no' => $employee->getEmployeeNo(),
            'email' => $employee->getEmail()->value(),
            'phone' => $employee->getPhone()->value(),
            'designation' => $employee->getDesignation(),
            'department' => $employee->getDepartment(),
        ]);
    }

    public function update(DomainEmployee $employee)
    {
        $this->employee->where('id')->update([
            'first_name' => $employee->getFirstName(),
            'last_name' => $employee->getLastName(),
            'employee_no' => $employee->getEmployeeNo(),
            'email' => $employee->getEmail()->value(),
            'phone' => $employee->getPhone()->value(),
            'designation' => $employee->getDesignation(),
            'department' => $employee->getDepartment(),
        ]);
    }

    public function findById(int $id): Employee
    {
        return $this->employee->find($id);
    }

    public function delete(int $id)
    {
        $this->employee->where($id)->delete();
    }
}
