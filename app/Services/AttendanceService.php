<?php

namespace App\Services;

use App\Domain\Shift\Shift;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceService
{
    public function index(int $employeeId)
    {
        $attendances = Attendance::where('employee_id', $employeeId)->with('shift')->get();

        $result = [];

        foreach ($attendances as $attendance) {
            $data = new \App\Domain\Attendance\Attendance(
                $attendance->id,
                $attendance->employee_id,
                new Shift(
                    $attendance->shift->id,
                    $attendance->shift->name,
                    $attendance->shift->start_time,
                    $attendance->shift->end_time,
                    $attendance->shift->break_duration,
                    $attendance->shift->late_grace_period,
                    $attendance->shift->early_leave_grace_period
                ),
                $attendance->check_in ? Carbon::parse($attendance->check_in) : null,
                $attendance->check_out ? Carbon::parse($attendance->check_out) : null
            );

            $result[] = array_merge(
                $attendance->toArray(),
                [
                    'status' => $data->getStatus(),
                    'working_hour' => $data->workedHours(),
                ]
            );
        }

        return $result;
    }

    public function checkIn(int $employeeId, int $shiftId)
    {
        Attendance::create([
            'employee_id' => $employeeId,
            'shift_id' => $shiftId,
            'check_in' => Carbon::now()
        ]);
    }

    public function checkOut(int $employeeId, int $shiftId)
    {
        Attendance::where('employee_id')
            ->where('shift_id', $shiftId)
            ->where('employee_id', $employeeId)
            ->update(['check_out' => Carbon::now()]);
    }
}
