<?php

namespace App\Domain\Attendance;

use App\Domain\Shift\Shift;
use Carbon\Carbon;

class Attendance
{
    private const STATUS_EARLY_LEAVE = 'EARLY LEAVE';

    private const STATUS_ON_TIME = 'On Time';

    private const STATUS_LATE = 'Late';

    private ?int $id;

    private int $employeeId;

    private Shift $shift;

    private Carbon $checkIn;

    private ?Carbon $checkOut = null;

    private ?Carbon $breakIn = null;

    private ?Carbon $breakOut = null;

    public function __construct(
        ?int $id,
        int $employeeId,
        Shift $shift,
        Carbon $checkIn,
        ?Carbon $checkOut
    ) {
        $this->id = $id;
        $this->employeeId = $employeeId;
        $this->shift = $shift;
        $this->checkIn = $checkIn;
        $this->checkOut = $checkOut;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmployeeId(): int
    {
        return $this->employeeId;
    }

    public function getCheckount(): Carbon
    {
        return $this->checkOut;
    }

    public function checkOut(Carbon $time): void
    {
        $this->checkOut = $time;
    }

    public function breakIn(Carbon $time): void
    {
        $this->breakIn = $time;
    }

    public function breakOut(Carbon $time): void
    {
        $this->breakOut = $time;
    }

    public function isLate(): bool
    {
        $shiftStart = Carbon::parse($this->shift->getStartTime());

        return $this->checkIn->gt($shiftStart->addMinutes($this->shift->getLateGracePeriod()));
    }

    public function isEarlyLeave(): bool
    {
        if (!$this->checkOut) {
            return false;
        }

        $shiftEnd = Carbon::parse($this->shift->getEndTime());

        return $this->checkOut->lt($shiftEnd->subMinutes($this->shift->getEarlyLeaveGracePeriod()));
    }

    public function getBreakTime()
    {
        if ($this->breakOut && $this->breakIn) {
            return $this->breakOut->diffInMinutes($this->breakIn);
        }

        return $this->shift->getBreakDuration();
    }

    public function getBreakIn(): Carbon
    {
        return $this->breakIn;
    }

    public function getBreakOut(): Carbon
    {
        return $this->breakOut;
    }

    public function workedHours(): float
    {
        if (!$this->checkOut) {
            return 0;
        }
        $total = $this->checkOut->diffInMinutes($this->checkIn);
        $total -= $this->getBreakTime();

        return $total / 60;
    }

    public function getStatus(): array
    {
        $result = [];

        if ($this->isLate()) {
            $result[] = self::STATUS_LATE;
        } else {
            $result[] = self::STATUS_ON_TIME;
        }

        if ($this->isEarlyLeave()) {
            $result[] = self::STATUS_EARLY_LEAVE;
        }

        return $result;
    }
}
