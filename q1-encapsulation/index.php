<?php

declare(strict_types=1);

class StudentRecord
{public readonly string $studentId;
private string $name;

private array $scores = [];

public function __construct(
    string $studentId,
    string $name
) {
    if (!preg_match('/^\d{8}$/', $studentId)) {
        throw new InvalidArgumentException(
            "Student ID must contain exactly 8 digits."
        );
    }

    $this->studentId = $studentId;
    $this->name = $name;
}
public function setName(string $name): void
{
    $name = trim($name);

    if ($name === '') {
        throw new InvalidArgumentException(
            "Student name cannot be empty."
        );
    }

    $this->name = $name;
}

public function getName(): string
{
    return $this->name;
}
public function addScore(string $courseCode, float $score): bool
{
    $courseCode = trim($courseCode);

    if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
        return false;
    }

    if ($score < 0 || $score > 100) {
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
    if (count($this->scores) === 0) {
        return 0.0;
    }

    return round(
        array_sum($this->scores) / count($this->scores),
        2
    );
}
public function getGrade(): string
{
    return match (true) {
        $this->getAverage() >= 80 => 'A',
        $this->getAverage() >= 75 => 'B+',
        $this->getAverage() >= 70 => 'B',
        $this->getAverage() >= 65 => 'C+',
        $this->getAverage() >= 60 => 'C',
        $this->getAverage() >= 55 => 'D+',
        $this->getAverage() >= 50 => 'D',
        $this->getAverage() >= 45 => 'E',
        default => 'F',
    };
}
}
// ==============================
// TEST PROGRAM - QUESTION 1
// ==============================

$student = new StudentRecord("12345678", "Ama Mensah");

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;

$student->setName("Ama Owusu");

echo "Updated Name: " . $student->getName() . PHP_EOL;

echo PHP_EOL . "Adding Scores:" . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 123", 75.0));
var_dump($student->addScore("CBAS 210", 65.0));

// Invalid course code
var_dump($student->addScore("dcit 201", 80.0));

// Invalid score
var_dump($student->addScore("DCIT 202", 105.0));

// Duplicate course
var_dump($student->addScore("DCIT 201", 90.0));

echo PHP_EOL . "Student Results:" . PHP_EOL;

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . PHP_EOL;
echo "Number of Courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . number_format($student->getAverage(), 2) . PHP_EOL;
echo "Grade: " . $student->getGrade() . PHP_EOL;
echo PHP_EOL . "Testing Failure Cases:" . PHP_EOL;

// Test invalid student ID
try {
    $invalidStudent = new StudentRecord("123", "Kojo");
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . PHP_EOL;
}

// Test empty name
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

// Test private property protection
try {
    echo $student->name;
} catch (Error $e) {
    echo "Private name protected." . PHP_EOL;
}

try {
    $student->scores = [];
} catch (Error $e) {
    echo "Private scores protected." . PHP_EOL;
}

// Test readonly property protection
try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Readonly student ID protected." . PHP_EOL;
}