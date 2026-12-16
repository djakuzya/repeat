<?php

class Group {
    public $groupName;
    public $students = [];

    function addStudent($student) {
        $this->students[] = $student;
    }

    function getGroupAverage() {
        $sum = 0;
        $count = 0;
        foreach ($this->students as $student) {
            foreach ($student->grades as $grade) {
                $sum += $grade;
                $count++;
            }
        }
        if ($count == 0) {
            return 0;
        }
        return $sum / $count;
    }

    function getBestStudent() {
        $best = null;
        $bestAvg = -1;
        foreach ($this->students as $student) {
            $avg = $student->getAverage();
            if ($avg > $bestAvg) {
                $bestAvg = $avg;
                $best = $student;
            }
        }
        return $best;
    }
}
