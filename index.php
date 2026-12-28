<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "QUESTION 1: ENCAPSULATION\n";
echo "========================\n";

try {
    $record = new StudentRecord('22452221', '  Philip Botchway  ');
    echo "Student: " . $record->getName() . PHP_EOL;
    echo "Student ID: " . $record->studentId . PHP_EOL;

    echo "\nAdding scores:\n";
    var_export($record->addScore('DCIT 201', 85.5));
    echo " - DCIT 201\n";
    var_export($record->addScore('MATH 123', 76.0));
    echo " - MATH 123\n";
    var_export($record->addScore('DCIT 201', 90.0));
    echo " - duplicate DCIT 201 (expected false)\n";
    var_export($record->addScore('DCIT 202', 105.0));
    echo " - score above 100 (expected false)\n";
    var_export($record->addScore('dcit 203', 60.0));
    echo " - badly formatted code (expected false)\n";

    echo "\nCourse count: " . $record->getCourseCount() . PHP_EOL;
    echo "Average: " . number_format($record->getAverage(), 2) . PHP_EOL;
    echo "Grade for DCIT 201: " . $record->getGrade('DCIT 201') . PHP_EOL;
    echo "Grade for MATH 123: " . $record->getGrade('MATH 123') . PHP_EOL;
    echo "Grade for missing course: " . $record->getGrade('DCIT 299') . PHP_EOL;

    echo "\nPrivate scores are accessed through getScore():\n";
    print_r($record->getScore());

    echo "\nTesting an empty name:\n";
    try {
        $record->setName('   ');
    } catch (InvalidArgumentException $exception) {
        echo "Rejected: " . $exception->getMessage() . PHP_EOL;
    }

    echo "\nTesting direct access to private scores:\n";
    try {
        /** @phpstan-ignore-next-line Deliberate access violation for the assignment test. */
        $record->scores['DCIT 204'] = 99.0;
    } catch (Error $error) {
        echo "Rejected: private property cannot be accessed outside the class.\n";
    }

    echo "\nTesting change to readonly studentId:\n";
    try {
        /** @phpstan-ignore-next-line Deliberate readonly violation for the assignment test. */
        $record->studentId = '12345678';
    } catch (Error $error) {
        echo "Rejected: readonly studentId cannot be changed after construction.\n";
    }
} catch (Throwable $exception) {
    echo "Unexpected error: " . $exception->getMessage() . PHP_EOL;
}
