<?php

namespace App\Contracts;

use App\Domain\Shift\Shift;

interface ShiftRepositoryInterface
{
    public function index();

    public function create(Shift $shift): Shift;

    public function update();

    public function findById(Shift $shift): Shift;

    public function delete(int $id);
}
