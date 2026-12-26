<?php
// Name: Agumbillah Ted Sacksera | Student ID: 22472520 | Question 01

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $added): void
{
    echo $label . ": " . ($added ? "added" : "rejected") . PHP_EOL;
}

$record = new StudentRecord("12345678", "  Ama Mensah  ");
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo "Average with no scores: {$record->getAverage()}" . PHP_EOL;

show("DCIT 201, 85", $record->addScore("DCIT 201", 85));
show("MATH 223, 72", $record->addScore("MATH 223", 72));
show("PHYS 143, 44", $record->addScore("PHYS 143", 44));
show("UGRC 210, 101 (above 100)", $record->addScore("UGRC 210", 101));
show("UGRC 210, -1 (below 0)", $record->addScore("UGRC 210", -1));
show("DCIT 201 again (duplicate)", $record->addScore("DCIT 201", 90));
show("dcit201 (bad format)", $record->addScore("dcit201", 60));

echo "Course count: {$record->getCourseCount()}" . PHP_EOL;
echo "Score for DCIT 201: {$record->getScore("DCIT 201")}" . PHP_EOL;
echo "Average: {$record->getAverage()}" . PHP_EOL;
foreach (["DCIT 201", "MATH 223", "PHYS 143", "STAT 111"] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}" . PHP_EOL;
}

try {
    new StudentRecord("123", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}" . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}" . PHP_EOL;
}
