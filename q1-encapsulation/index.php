<?php
// Name: kate Anane
// Student ID: 22489260
// Question: Q1 - Encapsulation

declare(strict_types=1);

require_once 'StudentRecord.php';

try {
    $student = new StudentRecord("22489260", "Kate Anane");

    echo "STUDENT ACADEMIC RECORD\n";
    echo "Name: " . $student->getName() . "\n";
    echo "Student ID: " . $student->studentId . "\n\n";

    echo "ADDING SCORES\n";

    var_dump($student->addScore("DCIT 201", 85));
    var_dump($student->addScore("DCIT 203", 76));
    var_dump($student->addScore("DCIT 205", 68));

    echo "\nTESTING INVALID SCORES\n";

    var_dump($student->addScore("DCIT 207", 120));
    var_dump($student->addScore("DCIT 201", 90));
    var_dump($student->addScore("DCIT201", 75));

    echo "\nACADEMIC RESULTS\n";
    echo "Course count: " . $student->getCourseCount() . "\n";
    echo "Average: " . $student->getAverage() . "\n";

    echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
    echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . "\n";
    echo "DCIT 209 Grade: " . $student->getGrade("DCIT 209") . "\n";

    echo "\nTESTING EMPTY NAME\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo $e->getMessage() . "\n";
    }

    echo "\nTESTING PRIVATE SCORES\n";

    try {
        $scoresProperty = new ReflectionProperty(StudentRecord::class, 'scores');
        var_dump($scoresProperty->getValue($student));
    } catch (Throwable $e) {
        echo "Private scores cannot be accessed directly.\n";
    }

    echo "\nTESTING READONLY STUDENT ID\n";

    try {
        $changeStudentId = Closure::bind(
            function () {
                $this->studentId = "12345678";
            },
            $student,
            StudentRecord::class
        );
        $changeStudentId();
    } catch (Error $e) {
        echo "Student ID cannot be changed.\n";
    }

} catch (Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
}