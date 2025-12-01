<?php

namespace App\Domain\Employee;

class Employee
{
    private ?int $id;

    private string $firstName;

    private string $lastName;

    private string $employeeNo;

    private Phone $phone;

    private Email $email;

    private string $designation;

    private string $department;

    public function __construct(
        ?int $id,
        string $firstName,
        string $lastName,
        string $employeeNo,
        Phone $phone,
        Email $email,
        string $designation,
        string $department
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->employeeNo = $employeeNo;
        $this->phone = $phone;
        $this->email = $email;
        $this->designation = $designation;
        $this->department = $department;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getEmployeeNo(): string
    {
        return $this->employeeNo;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getPhone(): Phone
    {
        return $this->phone;
    }

    public function getDesignation(): string
    {
        return $this->designation;
    }

    public function getDepartment(): string
    {
        return $this->department;
    }
}
