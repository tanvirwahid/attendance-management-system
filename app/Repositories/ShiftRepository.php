<?php

namespace App\Repositories;

use App\Contracts\ShiftRepositoryInterface;
use App\Models\Shift;
use App\Domain\Shift\Shift as DomainShift;

class ShiftRepository implements ShiftRepositoryInterface
{
    public function __construct(private readonly Shift $shift)
    {
    }

    public function index()
    {
        return $this->shift->paginate();
    }


    public function create(DomainShift $shift): Shift
    {
        return $this->shift->create([
            'name' => $shift->getName(),
            'start_time' => $shift->getStartTime(),
            'end_time' => $shift->getEndTime(),
            'break_duration' => $shift->getBreakDuration(),
            'late_grace_period' => $shift->getLateGracePeriod(),
            'early_leave_grace_period' => $shift->getEarlyLeaveGracePeriod()
        ]);
    }

    public function update(DomainShift $shift)
    {
        return $this->shift->where('id', $shift->getId())->update([
            'name' => $shift->getName(),
            'start_time' => $shift->getStartTime(),
            'end_time' => $shift->getEndTime(),
            'break_duration' => $shift->getBreakDuration(),
            'late_grace_period' => $shift->getLateGracePeriod(),
            'early_leave_grace_period' => $shift->getEarlyLeaveGracePeriod()
        ]);
    }

    public function findById(int $id): Shift
    {
        return $this->shift->find($id);
    }

    public function delete(int $id)
    {
        $this->shift->where($id)->delete();
    }
}
