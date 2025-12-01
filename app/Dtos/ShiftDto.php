<?php

namespace App\Dtos;

class ShiftDto
{
    public function __construct(
        public string $name,
        public string $startTime,
        public string $endTime,
        public int $breakDuration,
        public int $lateGracePeriod,
        public int $earlyLeaveGracePeriod
    ) {
    }
}
