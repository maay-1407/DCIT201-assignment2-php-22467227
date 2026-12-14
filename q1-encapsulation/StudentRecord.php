<?php

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/^\d{8}$/', $this->studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($this->name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }
        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);
        if ($count === 0) {
            return 0.0;
        }

        return round(array_sum($this->scores) / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80.0 => 'A',
            $score >= 75.0 => 'B+',
            $score >= 70.0 => 'B',
            $score >= 65.0 => 'C+',
            $score >= 60.0 => 'C',
            $score >= 55.0 => 'D+',
            $score >= 50.0 => 'D',
            $score >= 45.0 => 'E',
            default => 'F',
        };
    }
}