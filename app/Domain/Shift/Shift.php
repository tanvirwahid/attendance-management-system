<?php

namespace App\Domain\Shift;

class Shift
{
    private ?int $id;

    private string $name;

    private string $startTime;

    private string $endTime;

    private int $breakDuration;

    private int $lateGracePeriod;

    private int $earlyLeaveGracePeriod;

    public function __construct(
        ?int $id,
        string $name,
        string $startTime,
        string $endTime,
        int $breakDuration,
        int $lateGracePeriod,
        int $earlyLeaveGracePeriod
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->startTime = $startTime;
        $this->endTime = $endTime;
        $this->breakDuration = $breakDuration;
        $this->lateGracePeriod = $lateGracePeriod;
        $this->earlyLeaveGracePeriod = $earlyLeaveGracePeriod;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getStartTime(): string
    {
        return $this->startTime;
    }

    public function getEndTime(): string
    {
        return $this->endTime;
    }

    public function getBreakDuration(): int
    {
        return $this->breakDuration;
    }

    public function getLateGracePeriod(): int
    {
        return $this->lateGracePeriod;
    }

    public function getEarlyLeaveGracePeriod(): int
    {
        return $this->earlyLeaveGracePeriod;
    }
}
