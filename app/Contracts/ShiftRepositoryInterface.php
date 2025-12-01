<?php

namespace App\Contracts;

use App\Domain\Shift\Shift as DomainShift;
use App\Models\Shift;

interface ShiftRepositoryInterface
{
    public function index();

    public function create(DomainShift $shift): Shift;

    public function update(DomainShift $shift);

    public function findById(int $id): Shift;

    public function delete(int $id);
}
