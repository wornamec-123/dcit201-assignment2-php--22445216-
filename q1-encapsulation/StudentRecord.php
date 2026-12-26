<?php
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be 8 digits.');
        }
        $this->setName($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function addScore(string $course, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $course)) {
            return false;
        }
        if ($score < 0 || $score > 100 || isset($this->scores[$course])) {
            return false;
        }

        $this->scores[$course] = $score;
        return true;
    }

    public function getScore(string $course): ?float
    {
        return $this->scores[$course] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $course): string
    {
        if (!isset($this->scores[$course])) {
            return 'N/A';
        }

        $score = $this->scores[$course];
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}