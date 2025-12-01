<?php

namespace App\Services;

use App\Contracts\ShiftRepositoryInterface;
use App\Dtos\ShiftDto;
use App\Models\Shift;

class ShiftService
{
    public function __construct(private readonly ShiftRepositoryInterface $shiftRepository)
    {
    }

    public function index()
    {
        return $this->shiftRepository->index();
    }

    public function create(ShiftDto $data): Shift
    {
        return $this->shiftRepository->create(new \App\Domain\Shift\Shift(
            null,
            $data->name,
            $data->startTime,
            $data->endTime,
            $data->breakDuration,
            $data->lateGracePeriod,
            $data->earlyLeaveGracePeriod,
        ));
    }

    public function update(int $id, ShiftDto $data)
    {
        $shift = $this->shiftRepository->findById($id);

        $this->shiftRepository->update(new \App\Domain\Shift\Shift(
            $shift->id,
            $data->name,
            $data->startTime,
            $data->endTime,
            $data->breakDuration,
            $data->lateGracePeriod,
            $data->earlyLeaveGracePeriod,
        ));

    }

    public function delete(int $id)
    {
        $this->shiftRepository->delete($id);
    }
}
