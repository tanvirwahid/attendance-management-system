<?php

namespace App\Http\Controllers;

use App\Dtos\ShiftDto;
use App\Http\Requests\ShiftCreateRequest;
use App\Http\Requests\ShiftUpdateRequest;
use App\Services\ShiftService;
use Illuminate\Http\Request;

class ShifhtController extends Controller
{
    public function __construct(private readonly ShiftService $service)
    {
    }

    public function index()
    {
        return $this->service->index();
    }

    public function create(ShiftCreateRequest $request)
    {
        $dto = new ShiftDto(
            name: $request->input('name'),
            startTime: $request->input('start_time'),
            endTime: $request->input('end_time'),
            breakDuration: (int) $request->input('break_duration', 0),
            lateGracePeriod: (int) $request->input('late_grace_period', 0),
            earlyLeaveGracePeriod: (int) $request->input('early_leave_grace_period', 0),
        );

        $shift = $this->service->create($dto);

        return response()->json([
            'message' => 'Shift created successfully',
            'data' => $shift,
        ], 201);
    }

    public function update(int $id, ShiftUpdateRequest $request)
    {
        $dto = new ShiftDto(
            name: $request->input('name'),
            startTime: $request->input('start_time'),
            endTime: $request->input('end_time'),
            breakDuration: (int) $request->input('break_duration', 0),
            lateGracePeriod: (int) $request->input('late_grace_period', 0),
            earlyLeaveGracePeriod: (int) $request->input('early_leave_grace_period', 0),
        );

        $this->service->update($id, $dto);
    }

    public function delete(int $id)
    {
        $this->service->delete($id);
    }
}
