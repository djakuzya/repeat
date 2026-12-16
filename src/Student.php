<?php

class Student {
    public $firstName;
    public $lastName;
    public $grades = [];

    function addGrade($grade) {
        $this->grades[] = $grade;
    }

    function getAverage() {
        if (count($this->grades) == 0) {
            return 0;
        }
        return array_sum($this->grades) / count($this->grades);
    }
}
