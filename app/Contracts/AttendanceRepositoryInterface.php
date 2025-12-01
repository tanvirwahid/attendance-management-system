<?php

namespace App\Contracts;

use App\Domain\Attendance\Attendance;

interface AttendanceRepositoryInterface
{
    public function create(Attendance $attendance): Attendance;

    public function index();

    public function update(Attendance $attendance);
}
