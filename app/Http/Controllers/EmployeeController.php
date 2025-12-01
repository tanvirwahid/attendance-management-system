<?php

namespace App\Http\Controllers;

use App\Dtos\EmployeeDto;
use App\Http\Requests\EmployeeCreateRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Services\EmployeeService;

class EmployeeController extends Controller
{
    public function __construct(private readonly EmployeeService $service)
    {
    }

    public function index()
    {
        return $this->service->index();
    }

    public function create(EmployeeCreateRequest $request)
    {
        return $this->service->create(new EmployeeDto(
            $request->first_name,
            $request->last_name,
            $request->employee_no,
            $request->phone,
            $request->email,
            $request->designation,
            $request->department
        ));
    }

    public function update(int $id, EmployeeUpdateRequest $request)
    {
        $this->service->update($id, new EmployeeDto(
            $request->first_name,
            $request->last_name,
            $request->employee_no,
            $request->phone,
            $request->email,
            $request->designation,
            $request->department
        ));
    }

    public function delete(int $id)
    {
        $this->service->delete($id);
    }
}
