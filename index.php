<?php

require_once 'src/Student.php';
require_once 'src/Group.php';
require_once 'functions/functions.php';

$student1 = new Student();
$student1->firstName = 'Иван';
$student1->lastName = 'Иванов';
$student1->addGrade(5);
$student1->addGrade(4);
$student1->addGrade(5);

$student2 = new Student();
$student2->firstName = 'Пётр';
$student2->lastName = 'Петров';
$student2->addGrade(3);
$student2->addGrade(4);

$student3 = new Student();
$student3->firstName = 'Мария';
$student3->lastName = 'Сидорова';
$student3->addGrade(5);
$student3->addGrade(5);
$student3->addGrade(4);
$student3->addGrade(5);

$students = [$student1, $student2, $student3];

$group = new Group();
$group->groupName = 'Группа 1';

foreach ($students as $student) {
    $group->addStudent($student);
}

foreach ($students as $student) {
    printStudentInfo($student);
}

echo "\n";
printGroupInfo($group);

echo "\n";
$best = $group->getBestStudent();
if ($best != null) {
    echo 'Лучший студент: ' . $best->firstName . ' ' . $best->lastName . ' — ' . round($best->getAverage(), 2) . "\n";
}
