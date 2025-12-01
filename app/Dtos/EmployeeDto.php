<?php

namespace App\Dtos;

class EmployeeDto
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $employeeNo,
        public string $phone,
        public string $email,
        public string $designation,
        public string $department
    ) {}
}
