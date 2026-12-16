<?php

function printStudentInfo($student) {
    echo $student->firstName . ' ' . $student->lastName . ' — средний балл: ' . round($student->getAverage(), 2) . "\n";
}

function printGroupInfo($group) {
    echo 'Группа: ' . $group->groupName . "\n";
    echo 'Количество студентов: ' . count($group->students) . "\n";
    echo 'Общий средний балл: ' . round($group->getGroupAverage(), 2) . "\n";
}
