<?php

namespace App\Contracts;

use App\Domain\Attendance\Attendance as DomainAttendance;
use App\Models\Attendance;

interface AttendanceRepositoryInterface
{
    public function create(DomainAttendance $attendance): Attendance;

    public function index();

    public function update(Attendance $attendance);
}
