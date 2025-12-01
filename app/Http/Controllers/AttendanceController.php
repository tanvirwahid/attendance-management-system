<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Shift;
use App\Services\AttendanceService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $service)
    {
    }

    public function reports(Employee $employee)
    {
        return $this->service->index($employee->id);
    }

    public function checkIn(Employee $employee, Shift $shift)
    {
        $this->service->checkIn($employee->id, $shift->id);
    }

    public function checkOut(Employee $employee, Shift $shift)
    {
        $this->service->checkOut($employee->id, $shift->id);
    }

}
